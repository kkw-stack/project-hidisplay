#!/bin/bash

set -eu

PROJECT_NAME=j12hidisplay-dev

docker compose -p ${PROJECT_NAME} restart
