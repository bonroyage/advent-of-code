# Run through Docker when the daemon is running, otherwise use the local PHP
runner := if `docker info >/dev/null 2>&1 && echo yes || echo no` == "yes" { "docker compose run --rm php" } else { "" }

default:
    @just --list

install:
    {{runner}} composer install

update:
    {{runner}} composer update

make year day:
    {{runner}} php application make {{year}} {{day}}

solve year day="":
    {{runner}} php application solve {{year}} {{day}}

verify year day="":
    {{runner}} php application solve {{year}} {{day}} --sample

test *args:
    {{runner}} php application test {{args}}

# Fix code style; pass --test to only check
lint *args:
    {{runner}} vendor/bin/pint {{args}}
