# xinanzhijia22.xyz

1. ## 界面

### 登录页面![image](assets/image-20250916143304-20kuidr.png)

主页（右上为自研toast，模仿博客实现打字效果）

![image](assets/image-20250916143407-6amkh9q.png)

### 主页功能部分

![image](assets/image-20250916143538-3tozzgu.png)

![image](assets/image-20250916143629-pckdm4f.png)

### 作业提交界面

![image](assets/image-20250916143657-fzojimq.png)

![image](assets/image-20250916143715-y0q8i49.png)

![image](assets/image-20250916143722-j5qosgp.png)

![image](assets/image-20250916143753-g1rt058.png)

### 成绩查询页面

因为并没有采用智慧安大账密登录班级网站，所以为防止数据泄露，后续删除了该部分，[安大通](https://github.com/Yukon163/AHUTong)通过智慧安大登录实现了该功能，可以在安大通查看

![image](assets/image-20250916143912-u7w9wf0.png)

### 主页底部

![image](assets/image-20250916143753-g1rt058.png)

### 设置页面

![image](assets/image-20250916150039-f3vl4mo.png)

模仿了西电平台的设置页面

2. ## 部分具体实现

1. ### nginx部分

网站使用nginx搭建，同时还部署了个人博客，通过不同域名使用不同端口，最后使用nginx反向代理实现不同域名自动访问不同网站

‍

```conf
# nginx.conf
user  www www;
worker_processes auto;
error_log  /www/wwwlogs/nginx_error.log  crit;
pid        /www/server/nginx/logs/nginx.pid;
worker_rlimit_nofile 51200;

stream {
    # log_format main '$http_x_forwarded_for - $remote_user [$time_local] '
    #                 '"$request" $status $body_bytes_sent '
    #                 '"$http_referer" "$http_user_agent"';
  
    # access_log /www/wwwlogs/tcp-access.log tcp_format;
    # error_log /www/wwwlogs/tcp-error.log;
    include /www/server/panel/vhost/nginx/tcp/*.conf;
}

events
    {
        use epoll;
        worker_connections 51200;
        multi_accept on;
    }

http
    {
        include       mime.types;
		#include luawaf.conf;

		include proxy.conf;

        default_type  application/octet-stream;

        server_names_hash_bucket_size 512;
        client_header_buffer_size 32k;
        large_client_header_buffers 4 32k;
        client_max_body_size 50m;

        sendfile   on;
        tcp_nopush on;

        keepalive_timeout 60;

        tcp_nodelay on;

        fastcgi_connect_timeout 300;
        fastcgi_send_timeout 300;
        fastcgi_read_timeout 300;
        fastcgi_buffer_size 64k;
        fastcgi_buffers 4 64k;
        fastcgi_busy_buffers_size 128k;
        fastcgi_temp_file_write_size 256k;
		fastcgi_intercept_errors on;

        gzip on;
        gzip_min_length  1k;
        gzip_buffers     4 16k;
        gzip_http_version 1.1;
        gzip_comp_level 2;
        gzip_types     text/plain application/javascript application/x-javascript text/javascript text/css application/xml;
        gzip_vary on;
        gzip_proxied   expired no-cache no-store private auth;
        gzip_disable   "MSIE [1-6]\.";

        limit_conn_zone $binary_remote_addr zone=perip:10m;
		limit_conn_zone $server_name zone=perserver:10m;

        server_tokens off;

        # log_format main '$http_x_forwarded_for - $remote_user [$time_local] '
                    # '"$request" $status $body_bytes_sent '
                    # '"$http_referer" "$http_user_agent"';
        # access_log on;

server
    {
        listen 888;
        server_name phpmyadmin;
        index index.html index.htm index.php;
        root  /www/server/phpmyadmin;
            location ~ /tmp/ {
                return 403;
            }

        #error_page   404   /404.html;
        include enable-php.conf;

        location ~ .*\.(gif|jpg|jpeg|png|bmp|swf)$
        {
            expires      30d;
        }

        location ~ .*\.(js|css)?$
        {
            expires      12h;
        }

        location ~ /\.
        {
            deny all;
        }

        access_log  /www/wwwlogs/access.log;
    }
include /www/server/panel/vhost/nginx/*.conf;
}
```

班级网站配置文件：

```conf
server
{
    listen 80;
	listen 443 ssl http2;
    server_name xinanzhijia22.xyz www.xinanzhijia22.xyz;
    index index.php index.html index.htm default.php default.htm default.html;
    root /www/wwwroot/xinanzhijia22.xyz;

    #SSL-START SSL相关配置，请勿删除或修改下一行带注释的404规则
    #error_page 404/404.html;
    #HTTP_TO_HTTPS_START
    if ($server_port !~ 443){
        rewrite ^(/.*)$ https://$host$1 permanent;
    }
    #HTTP_TO_HTTPS_END
    ssl_certificate    /www/server/panel/vhost/cert/xinanzhijia22.xyz/fullchain.pem;
    ssl_certificate_key    /www/server/panel/vhost/cert/xinanzhijia22.xyz/privkey.pem;
    ssl_protocols TLSv1.1 TLSv1.2 TLSv1.3;
    ssl_ciphers EECDH+CHACHA20:EECDH+CHACHA20-draft:EECDH+AES128:RSA+AES128:EECDH+AES256:RSA+AES256:EECDH+3DES:RSA+3DES:!MD5;
    ssl_prefer_server_ciphers on;
    ssl_session_cache shared:SSL:10m;
    ssl_session_timeout 10m;
    add_header Strict-Transport-Security "max-age=31536000";
    error_page 497  https://$host$request_uri;

    #SSL-END

    #ERROR-PAGE-START  错误页配置，可以注释、删除或修改
    #error_page 404 /404.html;
    #error_page 502 /502.html;
    #ERROR-PAGE-END

    #PHP-INFO-START  PHP引用配置，可以注释或修改
    include enable-php-56.conf;
    #PHP-INFO-END

    #REWRITE-START URL重写规则引用,修改后将导致面板设置的伪静态规则失效
    include /www/server/panel/vhost/rewrite/xinanzhijia22.xyz.conf;
    #REWRITE-END

    #禁止访问的文件或目录
    location ~ ^/(\.user.ini|\.htaccess|\.git|\.env|\.svn|\.project|LICENSE|README.md)
    {
        return 404;
    }

    #一键申请SSL证书验证目录相关设置
    location ~ \.well-known{
        allow all;
    }

    #禁止在证书验证目录放入敏感文件
    if ( $uri ~ "^/\.well-known/.*\.(php|jsp|py|js|css|lua|ts|go|zip|tar\.gz|rar|7z|sql|bak)$" ) {
        return 403;
    }

    location ~ .*\.(gif|jpg|jpeg|png|bmp|swf)$
    {
        expires      30d;
        error_log /dev/null;
        access_log /dev/null;
    }

    location ~ .*\.(js|css)?$
    {
        expires      12h;
        error_log /dev/null;
        access_log /dev/null;
    }
    access_log  /www/wwwlogs/xinanzhijia22.xyz.log;
    error_log  /www/wwwlogs/xinanzhijia22.xyz.error.log;
}
```

个人博客配置文件：

```conf
log_format blog_log4fmt '$remote_addr [$time_local] '
                        '"$request" $status $bytes_sent '
                        '"$http_referer" "$http_user_agent" "$gzip_ratio"';

server {
    listen 80;
    listen 443 ssl http2;
    server_name yukon.fan www.yukon.fan;
    access_log /www/wwwlogs/yukon.icu.log blog_log4fmt;
    

    location / {
        proxy_pass http://127.0.0.1:4000;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
    }


    if ($server_port !~ 443){
        rewrite ^(/.*)$ https://$host$1 permanent;
    }
    #HTTP_TO_HTTPS_END
    ssl_certificate    /www/server/panel/vhost/cert/yukon.icu/fullchain.pem;
    ssl_certificate_key    /www/server/panel/vhost/cert/yukon.icu/privkey.pem;
    ssl_protocols TLSv1.1 TLSv1.2 TLSv1.3;
    ssl_ciphers EECDH+CHACHA20:EECDH+CHACHA20-draft:EECDH+AES128:RSA+AES128:EECDH+AES256:RSA+AES256:EECDH+3DES:RSA+3DES:!MD5;
    ssl_prefer_server_ciphers on;
    ssl_session_cache shared:SSL:10m;
    ssl_session_timeout 10m;
    add_header Strict-Transport-Security "max-age=31536000";
    error_page 497  https://$host$request_uri;
}
```

可以看到博客其实是监听的4000端口，通过反向代理到80端口

2. ### 网站部分

采用传统html+css+js+php+phpmyadmin方式

![image](assets/image-20250916150148-aawodqx.png)

‍
