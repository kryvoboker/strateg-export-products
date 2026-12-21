FROM redis:8.6.8-alpine3.23

RUN apk add --no-cache tzdata

ENV TZ=Europe/Kyiv

# Set time zone in container
RUN cp /usr/share/zoneinfo/Europe/Kyiv /etc/localtime \
  && echo "Europe/Kyiv" > /etc/timezone

# Import UID and GID from docker compose
ARG UID
ARG GID
ARG UMASK
ARG USERNAME

RUN deluser ${USERNAME} 2>/dev/null || true \
  && delgroup ${USERNAME} 2>/dev/null || true \
  && addgroup -g ${GID} ${USERNAME} \
  && adduser -D -u ${UID} -G ${USERNAME} -s /bin/sh ${USERNAME}

# Copy custom entrypoint and health check
COPY --chown=${UID}:${GID} .docker/dev/redis/entrypoint.sh /usr/local/bin/custom-entrypoint.sh

COPY .docker/dev/redis/healthcheck.sh /usr/local/bin/redis-healthcheck.sh

RUN chmod +x /usr/local/bin/custom-entrypoint.sh /usr/local/bin/redis-healthcheck.sh

USER ${USERNAME}

# No persistence: redis.conf sets dir /tmp (tmpfs), save "" and appendonly no
WORKDIR /tmp

EXPOSE 6379

ENTRYPOINT ["/usr/local/bin/custom-entrypoint.sh"]

CMD ["redis-server", "/usr/local/etc/redis/redis.conf"]
