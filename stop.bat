@echo off
setlocal

pushd "%~dp0"

docker compose -f "compose.yaml" -f "compose.override.yaml" down

popd

