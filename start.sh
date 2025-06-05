#!/bin/bash

# 仅启动 HTTP 服务（确保快速启动）
php spark serve --host=0.0.0.0 --port=${PORT:-8080}