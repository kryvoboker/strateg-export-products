# Development-only mail catcher (ADR 0009). Same tag as dev.strateg.ua's mailpit
# image by convention, so the host keeps one copy; not a hard requirement.
FROM axllent/mailpit:v1.34.1

ENV TZ=Europe/Kyiv

# set time zone in container (the image already ships tzdata)
RUN ln -fs /usr/share/zoneinfo/Europe/Kyiv /etc/localtime

# Import UID and GID from docker compose
ARG UID
ARG GID
ARG UMASK
ARG USERNAME

# Run Mailpit as an unprivileged user; it binds only ports above 1024
RUN addgroup -g ${GID} -S ${USERNAME} || true \
  && adduser -u ${UID} -S -G ${USERNAME} ${USERNAME} || true

USER ${USERNAME}
