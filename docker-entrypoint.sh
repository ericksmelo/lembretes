#!/bin/bash
set -e

# Iniciar cron
cron

# Executar comando padrão
exec "$@"
