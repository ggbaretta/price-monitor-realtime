# Price Monitor

Monitor de preços em tempo real usando Laravel 12 com WebSockets (Laravel Reverb).

## Sobre

Este projeto demonstra a implementação de atualizações em tempo real usando Laravel Reverb. Um comando artisan simula a atualização de preços de produtos (PlayStation 5) e transmite as mudanças via WebSocket para todos os clientes conectados.

## Tecnologias

- PHP 8.2+
- Laravel 12
- Laravel Reverb (WebSockets)
- Vite
- Tailwind CSS 4
- Laravel Echo + Pusher.js

## Requisitos

- PHP 8.2 ou superior
- Composer
- Node.js e npm
- SQLite (padrão) ou PostgreSQL (via Docker)

## Instalação

```bash
# Clonar e instalar dependências
composer setup
```

Ou manualmente:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
```

## Executando

```bash
# Inicia servidor, queue, logs e vite simultaneamente
composer dev
```

Isso executa:
- `php artisan serve` - Servidor web
- `php artisan queue:listen` - Processador de filas
- `php artisan pail` - Logs em tempo real
- `npm run dev` - Vite dev server

## Como Funciona

1. O comando `app:watch-price` gera um preço aleatório para o PlayStation 5
2. O evento `PriceUpdated` é disparado e transmitido via WebSocket
3. O frontend escuta o canal `price-monitor` e atualiza a interface

### Executar manualmente

```bash
php artisan app:watch-price
```

### Agendamento

O comando está configurado para rodar a cada minuto via scheduler:

```bash
php artisan schedule:work
```

## Docker

O projeto inclui configuração Docker Compose com:
- PostgreSQL 18
- Redis

```bash
./vendor/bin/sail up -d
```

## Estrutura Principal

```
app/
├── Console/Commands/WatchPrice.php  # Comando que simula atualização de preço
├── Events/PriceUpdated.php          # Evento broadcast
resources/js/app.js                  # Cliente WebSocket
```

## Licença

MIT
