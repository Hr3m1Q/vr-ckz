@echo off
setlocal

pushd "%~dp0"

set COMPOSE_FILES=-f "compose.yaml" -f "compose.override.yaml"

docker compose %COMPOSE_FILES% up -d
if errorlevel 1 goto :error

docker compose %COMPOSE_FILES% exec -T php composer install --no-interaction --prefer-dist
if errorlevel 1 goto :error

docker compose %COMPOSE_FILES% exec -T php php bin/console doctrine:database:create --if-not-exists
if errorlevel 1 goto :error

docker compose %COMPOSE_FILES% exec -T php php bin/console doctrine:migrations:migrate -n
if errorlevel 1 goto :error

docker compose %COMPOSE_FILES% exec -T php php bin/console cache:clear --env=prod
if errorlevel 1 goto :error

docker compose %COMPOSE_FILES% exec -T php php bin/console asset-map:compile --env=prod
if errorlevel 1 goto :error

start "" "http://localhost:8000/"

popd
exit /b 0

:error
echo.
echo Wystapil blad podczas uruchamiania. Sprawdz komunikaty powyzej.
popd
exit /b 1
