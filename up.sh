#!/bin/bash

set -eu

PROJECT_NAME=j12hidisplay-dev
ENV_FILE=.env.su103
COMPOSE_FILE=docker-compose.su103.yml

docker compose -p ${PROJECT_NAME} \
    --file ${COMPOSE_FILE} \
    --env-file ${ENV_FILE} \
    up -d --wait
