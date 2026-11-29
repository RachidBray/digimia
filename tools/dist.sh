#!/bin/sh
# Builds digimia.zip, the theme's release zip, from HEAD (git archive leaves
# out what .gitattributes marks export-ignore). Run from the theme folder:
# `yarn dist`.
#
# It checks the release first: style.css and package.json must give the same
# version, and readme.txt must have a changelog entry for it.
set -eu

version=$(sed -n 's/^Version: *//p' style.css)
package=$(sed -n 's/^[[:space:]]*"version": "\(.*\)",/\1/p' package.json)
fail=0
[ "$package" = "$version" ] || { echo "✗ package.json's version is $package; style.css says $version."; fail=1; }
grep -qxF "= $version =" readme.txt || { echo "✗ readme.txt has no changelog entry \"= $version =\" under == Changelog ==."; fail=1; }
if [ "$fail" -ne 0 ]; then
	echo "Fix these, commit, and run yarn dist again."
	exit 1
fi
git diff --quiet HEAD -- || echo "! Uncommitted changes: the zip is built from the last commit, without them."
git tag --points-at HEAD | grep -qxF "v$version" || echo "! The last commit isn't tagged v$version yet."

git archive --format=zip --prefix=digimia/ -o digimia.zip HEAD
echo "digimia.zip ($version): $(unzip -l digimia.zip | tail -1)"
