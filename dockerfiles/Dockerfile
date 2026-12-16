FROM node:24.22.3-alpine3.24

WORKDIR /home

ARG CACHEBUST=1
RUN npm install -g conhos@latest --prefer-online

CMD ["conhos", "server"]