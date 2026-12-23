#!/bin/bash
# The archive needs one top folder named after the package, whatever this folder is called.
set -eu
cd "$(dirname "$0")"
mkdir -p dist
rm -f dist/plandalf-1.0.0.zip
stage=$(mktemp -d)
mkdir "$stage/plandalf"
cp -R package.yml boot.php install.php update.php uninstall.php lang lib pages README.md CHANGELOG.md LICENSE icon.png "$stage/plandalf/"
out="$PWD/dist/plandalf-1.0.0.zip"
(cd "$stage" && zip -q -X -r "$out" plandalf)
