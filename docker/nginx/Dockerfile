FROM node:24-bookworm-slim AS assets
WORKDIR /app

COPY package.json package-lock.json .npmrc ./
RUN npm ci

COPY vite.config.js ./
COPY resources ./resources
RUN npm run build


FROM nginx:1.27-alpine

WORKDIR /var/www/html

COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY public ./public
COPY --from=assets /app/public/build ./public/build

RUN mkdir -p storage/app/public \
    && ln -sf ../storage/app/public public/storage
