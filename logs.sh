#!/bin/bash

PROJECT_NAME=j12hidisplay-dev

docker compose -p ${PROJECT_NAME} logs "${@}"
