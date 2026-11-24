#!/usr/bin/env python3
"""Download the pinned Vladivostok OpenMapTiles extract used by VenueMap."""

from concurrent.futures import ThreadPoolExecutor
from math import asinh, floor, pi, radians, tan
from pathlib import Path
from subprocess import check_output, CalledProcessError
import gzip
import time

ROOT = Path(__file__).resolve().parents[1] / 'public/maps/vladivostok-v1'
HOST = 'https://tiles.openfreemap.org'
SNAPSHOT = '20261122_124456_pt'
WEST, SOUTH, EAST, NORTH = 131.75, 43.02, 132.16, 43.40
GLYPHS = (0, 256, 512, 768, 1024, 1280, 8192, 8448, 65024, 65280)


def tiles():
    for z in range(10, 15):
        n = 2 ** z
        def x(lng):
            return floor((lng + 180) / 360 * n)
        def y(lat):
            return floor((1 - asinh(tan(radians(lat))) / pi) / 2 * n)
        # One extra tile on each edge for views at the pan boundary.
        for col in range(x(WEST) - 1, x(EAST) + 2):
            for row in range(y(NORTH) - 1, y(SOUTH) + 2):
                path = f'{z}/{col}/{row}.pbf'
                yield f'tiles/{path}', f'{HOST}/planet/{SNAPSHOT}/{path}'


def download(job):
    relative, url = job
    path = ROOT / relative
    if path.is_file():
        return
    for attempt in range(3):
        try:
            data = check_output(['curl', '--fail', '--silent', '--show-error', '--location', '--max-time', '20', url])
            if data.startswith(b'\x1f\x8b'):
                data = gzip.decompress(data)
            path.parent.mkdir(parents=True, exist_ok=True)
            temp = path.with_suffix('.tmp')
            temp.write_bytes(data)
            temp.replace(path)
            return
        except (OSError, CalledProcessError):
            if attempt == 2:
                raise
            time.sleep(attempt + 1)


if __name__ == '__main__':
    jobs = list(tiles())
    for start in GLYPHS:
        name = f'{start}-{start + 255}.pbf'
        jobs.append((f'fonts/Noto Sans Regular/{name}', f'{HOST}/fonts/Noto%20Sans%20Regular/{name}'))
    with ThreadPoolExecutor(max_workers=8) as pool:
        for index, _ in enumerate(pool.map(download, jobs), 1):
            if index % 100 == 0 or index == len(jobs):
                print(f'{index}/{len(jobs)}', flush=True)
