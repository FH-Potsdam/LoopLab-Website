#!/bin/bash

DEPLOY_SSH_HOST=user@looplab.fh-potsdam.de
DEPLOY_REMOTE_PATH=/var/www/html

rsync -az --no-owner --no-group --omit-dir-times --exclude-from=.deployignore -e ssh ./ "$DEPLOY_SSH_HOST:$DEPLOY_REMOTE_PATH/" && \
ssh -t "$DEPLOY_SSH_HOST" "cd $DEPLOY_REMOTE_PATH && cd .. && sudo chgrp -R www-data html/ && sudo chmod -R g=rwx html/ && cd $DEPLOY_REMOTE_PATH && composer install --no-dev --no-interaction"
