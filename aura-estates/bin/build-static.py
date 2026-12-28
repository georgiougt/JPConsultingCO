#!/usr/bin/env python3
"""
Pre-render the site to plain HTML for GitHub Pages.

GitHub Pages serves files; it cannot run PHP. This script runs the real PHP
site on a private port, crawls every public page in all three languages, and
writes what it serves to a folder Pages can host. The PHP stays the single
source of truth — nothing here re-implements a template.

What survives the trip: every listing, district guide, article and static
page, in English, Russian and Greek, with the language switcher, hreflang,
canonicals and structured data intact.

What cannot: anything that needs the server at request time. Enquiry forms
(POST), search filters (query strings — Pages ignores them) and the staff
area. assets/static-preview.js, added to the build only, switches those off
politely instead of letting them 404, and the whole preview is noindex so it
never competes in search with the real site once that launches.

    python3 aura-estates/bin/build-static.py \\
        --origin https://georgiougt.github.io --base JPConsultingCO --out _site

The database must exist first (php aura-estates/bin/seed.php and friends).
"""

from __future__ import annotations

import argparse
import html
import re
import shutil
import socket
import subprocess
import sys
import tempfile
import time
import urllib.error
import urllib.parse
import urllib.request
from pathlib import Path

APP_DIR = Path(__file__).resolve().parent.parent          # aura-estates/
REPO_DIR = APP_DIR.parent                                 # repository root

# Paths that only make sense with PHP behind them. The search endpoint is a
# redirect in each language; locale.php is the front controller itself.
SKIP = re.compile(r"/(admin|search|poisk|anazitisi)(/|$)|locale\.php|\.php$")

LINK = re.compile(r"""(?:href|src)\s*=\s*["']([^"'#]+)""", re.I)


def free_port() -> int:
    with socket.socket() as s:
        s.bind(("127.0.0.1", 0))
        return s.getsockname()[1]


def stage(base: str, into: Path) -> Path:
    """
    Lay the site out under /<base>/ so the app derives that prefix itself.

    url.php works out the base path from where the app sits under the
    document root, so copying aura-estates/ to <root>/<base>/ makes every
    generated link carry /<base>/ with no change to the PHP.
    """
    shutil.copy2(REPO_DIR / "router.php", into / "router.php")
    shutil.copytree(REPO_DIR / "shared", into / "shared")
    shutil.copytree(
        APP_DIR,
        into / base,
        ignore=shutil.ignore_patterns("node_modules", ".DS_Store", "*.log"),
    )
    return into


def serve(root: Path, port: int) -> subprocess.Popen:
    proc = subprocess.Popen(
        ["php", "-S", f"127.0.0.1:{port}", "-t", str(root), str(root / "router.php")],
        stdout=subprocess.DEVNULL,
        stderr=subprocess.DEVNULL,
    )
    for _ in range(50):
        try:
            with socket.create_connection(("127.0.0.1", port), timeout=0.2):
                return proc
        except OSError:
            time.sleep(0.1)
    proc.kill()
    sys.exit("PHP server did not start")


def main() -> None:
    parser = argparse.ArgumentParser(description=__doc__.split("\n\n")[0])
    parser.add_argument("--origin", required=True, help="e.g. https://georgiougt.github.io")
    parser.add_argument("--base", required=True, help="repository name, e.g. JPConsultingCO")
    parser.add_argument("--out", required=True, help="output folder (emptied first)")
    args = parser.parse_args()

    origin = args.origin.rstrip("/")
    parsed_origin = urllib.parse.urlparse(origin)
    prefix = "/" + args.base.strip("/")
    out = Path(args.out).resolve()

    if not (APP_DIR / "storage" / "jpconsulting.sqlite").exists():
        sys.exit("No database — run php aura-estates/bin/seed.php first.")

    if out.exists():
        shutil.rmtree(out)
    out.mkdir(parents=True)

    with tempfile.TemporaryDirectory() as tmp:
        root = stage(prefix.strip("/"), Path(tmp))
        port = free_port()
        server = serve(root, port)

        # The site builds its absolute URLs (canonical, hreflang, og:, the
        # sitemap) from the Host header and the forwarded scheme, so asking as
        # if we were the public host makes those correct without a rewrite.
        headers = {
            "Host": parsed_origin.netloc,
            "X-Forwarded-Proto": parsed_origin.scheme,
            "User-Agent": "build-static",
        }

        def fetch(path: str) -> tuple[int, str, bytes]:
            req = urllib.request.Request(f"http://127.0.0.1:{port}{path}", headers=headers)
            try:
                with urllib.request.urlopen(req, timeout=30) as resp:
                    return resp.status, resp.headers.get("Content-Type", ""), resp.read()
            except urllib.error.HTTPError as err:
                return err.code, err.headers.get("Content-Type", ""), err.read()

        def internal(url: str) -> str | None:
            """A link -> its server path, or None if it is not ours to save."""
            url = html.unescape(url.strip())
            if url.startswith(origin + "/"):
                url = url[len(origin):]
            if not url.startswith(prefix + "/") and url != prefix:
                return None
            path = urllib.parse.urlsplit(url).path    # query strings mean nothing on Pages
            return None if SKIP.search(path) else path

        def target(path: str, is_html: bool) -> Path:
            rel = path[len(prefix):].strip("/")
            if not is_html:
                return out / rel
            # /for-sale -> for-sale.html: Pages serves it at /for-sale with no
            # redirect, so the URL matches the canonical exactly.
            return out / ("index.html" if rel == "" else rel + ".html")

        queue = [prefix + "/", prefix + "/ru", prefix + "/el", prefix + "/sitemap.xml", prefix + "/robots.txt"]
        seen: set[str] = set()
        failures: list[str] = []
        pages = 0

        try:
            while queue:
                path = queue.pop(0)
                if path in seen:
                    continue
                seen.add(path)

                status, ctype, body = fetch(path)
                if status != 200:
                    failures.append(f"{status} {path}")
                    continue

                is_html = "text/html" in ctype
                dest = target(path, is_html)
                dest.parent.mkdir(parents=True, exist_ok=True)

                if is_html or "xml" in ctype:
                    text = body.decode("utf-8")
                    found = LINK.findall(text) if is_html else re.findall(r"<loc>([^<]+)</loc>", text)
                    for link in found:
                        nxt = internal(link)
                        if nxt and nxt not in seen:
                            queue.append(nxt)
                    if is_html:
                        text = finish_page(text, prefix)
                        pages += 1
                    dest.write_text(text, encoding="utf-8")
                else:
                    dest.write_bytes(body)

            # Pages serves /404.html for any missing path in the project.
            status, _, body = fetch(prefix + "/this-page-does-not-exist")
            if status == 404:
                (out / "404.html").write_text(finish_page(body.decode("utf-8"), prefix), encoding="utf-8")
        finally:
            server.terminate()

    # The crawl only finds what the HTML names. Fonts are named in the
    # stylesheet, so the folder is copied whole rather than file by file.
    shutil.copytree(
        APP_DIR / "assets",
        out / "assets",
        ignore=shutil.ignore_patterns("tailwind.src.css", ".DS_Store"),
        dirs_exist_ok=True,
    )
    shutil.copy2(Path(__file__).with_name("static-preview.js"), out / "assets" / "static-preview.js")
    (out / ".nojekyll").write_text("")   # serve files as-is; no Jekyll pass

    print(f"Built {pages} pages into {out}")
    if failures:
        print("Not saved:\n  " + "\n  ".join(failures))
        sys.exit(1)


def finish_page(text: str, prefix: str) -> str:
    """Mark the page as a preview and add the static-only script."""
    # A preview on github.io must not be indexed: once the real domain is
    # live it would be a full duplicate of it, on a host Google already trusts.
    text = re.sub(
        r'<meta name="robots" content="[^"]*">',
        '<meta name="robots" content="noindex, nofollow">',
        text,
    )
    script = f'<script src="{prefix}/assets/static-preview.js" defer></script>\n</body>'
    return text.replace("</body>", script, 1)


if __name__ == "__main__":
    main()
