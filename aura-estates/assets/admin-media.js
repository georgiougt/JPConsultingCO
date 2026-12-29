/* The property form: photographs sent one by one, the video made small before
   it is sent, and the map pin. Settings and addresses come from the page. */
(function () {
    'use strict';

    var root = document.getElementById('property-media');
    if (!root) { return; }
    var set  = JSON.parse(root.textContent);
    var form = document.getElementById('property-form');
    var busy = 0;

    var refName = function () { return (form.elements.ref && form.elements.ref.value) || ''; };

    var working = function (step) { busy += step; };
    form.addEventListener('submit', function (event) {
        if (!busy) { return; }
        event.preventDefault();
        window.alert('A photograph or the video is still being sent. Save when it has finished.');
    });
    window.addEventListener('beforeunload', function (event) {
        if (busy) { event.preventDefault(); }
    });

    /* One request to admin/media.php. Tried three times when the line drops. */
    var send = function (fields, blob, name, attempt) {
        var data = new FormData();
        data.append('_token', form.elements._token.value);
        data.append('ref', refName());
        Object.keys(fields).forEach(function (key) { data.append(key, fields[key]); });
        data.append('file', blob, name);

        return fetch(set.endpoint, { method: 'POST', body: data, credentials: 'same-origin' }).then(function (response) {
            return response.json().catch(function () { throw new TypeError('no answer'); }).then(function (body) {
                if (!response.ok) { throw new Error(body.error || 'could not be sent.'); }
                return body;
            });
        }, function () { throw new TypeError('offline'); }).catch(function (error) {
            if (!(error instanceof TypeError)) { throw error; }
            if ((attempt || 1) >= 3) { throw new Error('could not be sent. Check the connection and try again.'); }
            return new Promise(function (resolve) { setTimeout(resolve, 1500 * (attempt || 1)); })
                .then(function () { return send(fields, blob, name, (attempt || 1) + 1); });
        });
    };

    /* ---- Photographs ---------------------------------------------------- */

    var list    = document.getElementById('photo-list');
    var input   = form.querySelector('input[data-photo-input]');
    var note    = document.getElementById('photo-note');
    var counter = document.getElementById('photo-count');

    var kept = function () {
        return Array.prototype.filter.call(list.children, function (item) {
            var box = item.querySelector('input[name="photo_delete[]"]');
            return !box || !box.checked;
        }).length;
    };
    var renumber = function () {
        Array.prototype.forEach.call(list.children, function (item, i) {
            var place = item.querySelector('input[type=number]');
            if (!place) { return; }
            place.value = i + 1;
            place.max   = list.children.length;
            item.querySelector('input[type=radio]').checked = i === 0;
        });
        counter.textContent = kept() + ' of ' + set.maxPhotos;
        list.hidden = !list.children.length;
    };

    /* A phone picture is 5 to 15 MB; at the size the site shows it is 1 MB.
       Anything the browser cannot read goes as it is, for the server to judge. */
    var shrink = function (file) {
        if (!window.createImageBitmap || file.size < 400 * 1024) { return Promise.resolve(file); }

        return createImageBitmap(file).then(function (bitmap) {
            var scale  = Math.min(1, set.maxSide / Math.max(bitmap.width, bitmap.height));
            var canvas = document.createElement('canvas');
            canvas.width  = Math.max(1, Math.round(bitmap.width * scale));
            canvas.height = Math.max(1, Math.round(bitmap.height * scale));
            var pen = canvas.getContext('2d');
            pen.imageSmoothingQuality = 'high';
            pen.fillStyle = '#fff';
            pen.fillRect(0, 0, canvas.width, canvas.height);
            pen.drawImage(bitmap, 0, 0, canvas.width, canvas.height);
            bitmap.close();

            return new Promise(function (resolve) {
                canvas.toBlob(function (blob) { resolve(blob && blob.size < file.size ? blob : file); }, 'image/jpeg', 0.92);
            });
        }).catch(function () { return file; });
    };

    var addPhotos = function (files) {
        var room   = set.maxPhotos - kept();
        var queue  = files.slice(0, Math.max(0, room));
        var errors = files.length > queue.length
            ? ['A listing takes ' + set.maxPhotos + ' photographs: ' + (files.length - queue.length) + ' left out.'] : [];
        var done   = 0;
        var total  = queue.length;
        var say    = function () {
            note.textContent = (done < total ? 'Sending ' + (done + 1) + ' of ' + total + '…' : errors.length ? '' : total ? 'All sent. Save to put them on the site.' : '')
                + (errors.length ? ' ' + errors.join(' ') : '');
            note.classList.toggle('text-red-700', errors.length > 0);
        };

        var jobs = queue.map(function (file) {
            var item = document.createElement('li');
            item.className = 'photo-tile is-waiting';
            item.innerHTML = '<div class="aspect-[4/3] w-full rounded-lg bg-sand-100"></div><p class="mt-2 truncate px-1 text-xs text-stone-600"></p>';
            item.querySelector('p').textContent = file.name;
            list.appendChild(item);
            return { file: file, item: item };
        });
        renumber();
        say();

        var next = function () {
            var job = jobs.shift();
            if (!job) { return Promise.resolve(); }
            working(1);

            return shrink(job.file).then(function (blob) {
                return send({ kind: 'photo' }, blob, job.file.name);
            }).then(function (photo) {
                var tile = document.getElementById('photo-template').content.firstElementChild.cloneNode(true);
                tile.querySelector('img').src = photo.url;
                tile.querySelector('input[name="photo_added[]"]').value = photo.path;
                tile.querySelector('input[type=radio]').value = photo.key;
                tile.querySelector('input[type=number]').name = 'photo_order[' + photo.key + ']';
                tile.querySelector('input[type=checkbox]').value = photo.key;
                job.item.replaceWith(tile);
            }, function (error) {
                job.item.remove();
                errors.push('“' + job.file.name + '” ' + error.message);
            }).then(function () {
                working(-1);
                done++;
                renumber();
                say();
                return next();
            });
        };
        // Two at a time: quick, without crowding a small server.
        next();
        next();
    };

    if (input && window.fetch) {
        input.addEventListener('change', function () {
            var files = Array.prototype.slice.call(input.files || []);
            input.value = '';
            addPhotos(files);
        });
    }

    list.addEventListener('change', function (event) {
        var item = event.target.closest('li');
        if (event.target.type === 'radio') {
            list.insertBefore(item, list.firstElementChild);
        } else if (event.target.type === 'number') {
            var place = Math.max(1, Math.min(list.children.length, parseInt(event.target.value, 10) || 1));
            list.removeChild(item);
            list.insertBefore(item, list.children[place - 1] || null);
        }
        renumber();
        event.target.focus();
    });

    /* Or drag them, with a mouse. */
    var held = null;
    list.addEventListener('dragstart', function (event) {
        held = event.target.closest('li');
        event.dataTransfer.effectAllowed = 'move';
        event.dataTransfer.setData('text/plain', '');
        held.classList.add('is-held');
    });
    list.addEventListener('dragover', function (event) {
        var over = event.target.closest('li');
        if (!held) { return; }
        event.preventDefault();
        if (!over || over === held) { return; }
        var items = Array.prototype.slice.call(list.children);
        list.insertBefore(held, items.indexOf(held) < items.indexOf(over) ? over.nextSibling : over);
    });
    list.addEventListener('drop', function (event) { event.preventDefault(); });
    list.addEventListener('dragend', function () {
        if (held) { held.classList.remove('is-held'); }
        held = null;
        renumber();
    });
    renumber();

    /* ---- Video ---------------------------------------------------------- */

    var videoInput = document.getElementById('video-input');
    var videoNote  = document.getElementById('video-note');
    var videoBar   = document.getElementById('video-bar');
    var videoShow  = document.getElementById('video-show');
    var videoStop  = document.getElementById('video-stop');
    var stop       = null;

    var tell = function (text, bad) {
        videoNote.textContent = text;
        videoNote.classList.toggle('text-red-700', Boolean(bad));
    };
    var mb = function (bytes) { return (bytes / 1048576).toFixed(bytes < 10485760 ? 1 : 0) + ' MB'; };

    /* Two minutes at most, 720p, about 2 Mbit/s: made here, by the browser. */
    var convert = function (file, progress) {
        return import(set.converter).catch(function () {
            throw new Error('The video tool could not be loaded. Reload the page and try again.');
        }).then(async function (MB) {
            var old = new Error('This browser cannot make videos smaller. Use an up-to-date Chrome, Edge or Safari on a computer.');
            if (!('VideoEncoder' in window)) { throw old; }

            var source = new MB.Input({ source: new MB.BlobSource(file), formats: MB.ALL_FORMATS });
            var track  = null;
            try { track = await source.getPrimaryVideoTrack(); } catch (error) { /* not a video */ }
            if (!track) { throw new Error('“' + file.name + '” is not a video this browser can open.'); }
            if (!await track.canDecode()) {
                throw new Error('This browser cannot read the format of “' + file.name + '”. Try Safari or Chrome on another computer; or, on an iPhone, choose Settings, Camera, Formats, Most Compatible, and film again.');
            }

            var wide   = await track.getDisplayWidth();
            var high   = await track.getDisplayHeight();
            var scale  = Math.min(1, 1280 / Math.max(wide, high), 720 / Math.min(wide, high));
            var size   = { width: Math.max(2, Math.round(wide * scale / 2) * 2), height: Math.max(2, Math.round(high * scale / 2) * 2) };
            var rate   = 2200000;
            if (!await MB.canEncodeVideo('avc', { width: size.width, height: size.height, bitrate: rate })) { throw old; }

            var length = await source.computeDuration();
            var target = new MB.BufferTarget();
            var output = new MB.Output({ format: new MB.Mp4OutputFormat({ fastStart: 'in-memory' }), target: target });
            var work   = await MB.Conversion.init({
                input: source,
                output: output,
                tracks: 'primary',
                video: { width: size.width, height: size.height, fit: 'contain', codec: 'avc', bitrate: rate, frameRate: 30, allowTransformationMetadata: false },
                // No bit rate here: it would make the browser encode the sound anew,
                // which not all can, where a phone's can be copied as it is.
                audio: { codec: 'aac' },
                trim: { start: 0, end: Math.min(length, set.maxSeconds) },
                // Leaves out where the film was made, which phones write into it.
                tags: {},
                showWarnings: false
            });
            if (!work.isValid) { throw old; }
            work.onProgress = progress;
            stop = function () { work.cancel(); };
            await work.execute();
            stop = null;

            // A still from the first second or two, for the page to show until
            // someone presses play.
            var still = await new MB.CanvasSink(track, { width: size.width, height: size.height, fit: 'contain' })
                .getCanvas(Math.min(1.5, length / 2));
            var canvas = still && still.canvas;
            var poster = !canvas ? null : canvas.convertToBlob
                ? await canvas.convertToBlob({ type: 'image/jpeg', quality: 0.9 })
                : await new Promise(function (resolve) { canvas.toBlob(resolve, 'image/jpeg', 0.9); });

            return {
                blob: new Blob([target.buffer], { type: 'video/mp4' }),
                poster: poster,
                cut: length > set.maxSeconds + 1,
                mute: Boolean(await source.getPrimaryAudioTrack()) && !work.utilizedTracks.some(function (used) { return used.type === 'audio'; })
            };
        });
    };

    var sendVideo = async function (blob, progress) {
        var id     = Array.prototype.map.call(crypto.getRandomValues(new Uint8Array(16)), function (n) { return ('0' + n.toString(16)).slice(-2); }).join('');
        var answer = null;
        var off    = false;
        stop = function () { off = true; };
        for (var at = 0; at < blob.size; at += set.chunk) {
            if (off) { throw new Error('Stopped.'); }
            answer = await send({ kind: 'video', id: id, offset: at, total: blob.size }, blob.slice(at, at + set.chunk), 'part');
            progress(Math.min(1, (at + set.chunk) / blob.size));
        }
        return answer;
    };

    videoInput.addEventListener('change', async function () {
        var file = videoInput.files[0];
        videoInput.value = '';
        if (!file) { return; }

        working(1);
        videoInput.disabled = true;
        videoStop.hidden = videoBar.hidden = false;
        videoBar.value = 0;
        try {
            tell('Making the video smaller. Keep this page open and in front…');
            var made = await convert(file, function (part) { videoBar.value = part * 0.8; });
            tell('Sending the video (' + mb(made.blob.size) + ')…');
            var video  = await sendVideo(made.blob, function (part) { videoBar.value = 0.8 + part * 0.2; });
            var poster = made.poster ? await send({ kind: 'photo' }, made.poster, 'poster.jpg') : null;

            form.elements.video_added.value  = video.path;
            form.elements.poster_added.value = poster ? poster.path : '';
            if (form.elements.video_delete) { form.elements.video_delete.checked = false; }
            videoShow.src    = video.url;
            videoShow.poster = poster ? poster.url : '';
            videoShow.hidden = false;
            tell('Ready: ' + mb(file.size) + ' became ' + mb(made.blob.size) + '. '
                + (made.cut ? 'Only the first two minutes were kept. ' : '')
                + (made.mute ? 'This browser could not keep the sound; Chrome, Edge or Safari on Windows or a Mac can. ' : '')
                + 'Save to put it on the site.');
        } catch (error) {
            tell(/cancel/i.test(error.name + error.message) ? 'Stopped.' : error.message || 'The video could not be converted.', true);
        }
        stop = null;
        videoInput.disabled = false;
        videoStop.hidden = videoBar.hidden = true;
        working(-1);
    });
    videoStop.addEventListener('click', function () { if (stop) { stop(); } });

    /* ---- Map ------------------------------------------------------------ */

    var holder = document.getElementById('pin-map');
    var where  = form.elements.coordinates;
    if (holder && window.L) {
        var L    = window.L;
        var read = function () {
            var m = /^\s*\(?(-?\d{1,3}\.\d+)\s*[,;\s]\s*(-?\d{1,3}\.\d+)\)?\s*$/.exec(where.value)
                || /!3d(-?\d+\.\d+)!4d(-?\d+\.\d+)/.exec(where.value) || /@(-?\d+\.\d+),(-?\d+\.\d+)/.exec(where.value);
            return m ? L.latLng(Number(m[1]), Number(m[2])) : null;
        };
        var map  = L.map(holder, { scrollWheelZoom: false, center: [34.92, 33.1], zoom: 8 });
        L.tileLayer(set.tiles, { maxZoom: 19, attribution: set.credit }).addTo(map);
        var pin  = null;

        var place = function (spot, look) {
            if (!pin) {
                pin = L.marker(spot, { draggable: true, icon: L.divIcon({ className: 'map-pin', iconSize: [28, 40], iconAnchor: [14, 38] }) }).addTo(map);
                pin.on('dragend', function () { write(pin.getLatLng()); });
            }
            pin.setLatLng(spot);
            if (look) { map.setView(spot, 16); }
        };
        var write = function (spot) {
            where.value = spot.lat.toFixed(6) + ', ' + spot.lng.toFixed(6);
            // Placing a pin means wanting a map; roughly, until told otherwise.
            if (form.elements.map_mode.value === 'off') { form.elements.map_mode.value = 'area'; }
        };
        map.on('click', function (event) { place(event.latlng, false); write(event.latlng); });
        where.addEventListener('change', function () {
            var spot = read();
            if (spot) { place(spot, true); write(spot); } else if (!where.value.trim() && pin) { pin.remove(); pin = null; }
        });
        var look = function () {
            var centre = set.centres[form.elements.district.value];
            if (!pin && centre) { map.setView(centre, 12); }
        };
        form.elements.district.addEventListener('change', look);
        if (read()) { place(read(), true); } else { look(); }
    }
})();
