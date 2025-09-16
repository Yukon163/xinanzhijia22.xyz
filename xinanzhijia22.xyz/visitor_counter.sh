#!/bin/bash

export PATH=/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/sbin:/bin

LOGFILE="/www/wwwlogs/xinanzhijia22.xyz.log"
DATE=$(date '+%Y-%m-%d')
COUNT=$(awk '{print $1}' "$LOGFILE" | sort | uniq | wc -l)

echo "到 $DATE 为止信安之家共接待了 $COUNT 位访客" > /www/wwwroot/xinanzhijia22.xyz/access_count.txt
