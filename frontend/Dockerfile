FROM node:20-alpine3.17 as build

RUN corepack enable && corepack prepare pnpm@latest --activate

WORKDIR /app

ADD . .

RUN pnpm install

RUN pnpm run build

FROM idomi27/vue-runner as prod

COPY --from=build /app/dist /usr/share/nginx/html

