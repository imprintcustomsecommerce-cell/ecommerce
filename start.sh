#!/usr/bin/env bash
# One-click start for the Imprint Customs storefront (macOS / Linux).
# Windows users: double-click start.bat instead.
set -uo pipefail
cd "$(dirname "$0")"

bold=$(tput bold 2>/dev/null || true)
plain=$(tput sgr0 2>/dev/null || true)

say()  { printf '  %s\n' "$1"; }
step() { printf '  %s%s%s\n' "$bold" "$1" "$plain"; }

fail() {
    printf '\n  [X] %s\n' "$1"
    shift
    for line in "$@"; do printf '      %s\n' "$line"; done
    printf '\n  Setup stopped. Nothing was broken - fix the item above\n  and run ./start.sh again.\n\n'
    exit 1
}

echo
echo "  =========================================================="
echo "    IMPRINT CUSTOMS - starting the storefront"
echo "  =========================================================="
echo
say "First run takes a few minutes while it downloads what it"
say "needs. After that, starting takes a couple of seconds."
echo

# ------------------------------------------------------------------ PHP
PHP=""
for candidate in php php8.4 php8.3 php8.2 /usr/local/bin/php /opt/homebrew/bin/php; do
    if command -v "$candidate" >/dev/null 2>&1; then PHP="$candidate"; break; fi
done
[ -n "$PHP" ] || fail "PHP was not found on this computer." \
    "Install PHP 8.2 or newer, then run this again:" \
    "  macOS:  brew install php" \
    "  Ubuntu: sudo apt install php php-sqlite3 php-mbstring php-curl php-gd php-zip"

step "[1/6] PHP        $(command -v "$PHP")"

"$PHP" -r "exit(version_compare(PHP_VERSION,'8.2.0','>=')?0:1);" \
    || fail "PHP 8.2 or newer is required. This one is $("$PHP" -r 'echo PHP_VERSION;')."

"$PHP" -r '$m=array_diff(["pdo_sqlite","mbstring","openssl","fileinfo","curl","gd","zip"],array_map("strtolower",get_loaded_extensions())); if($m){echo implode(", ",$m);exit(1);}' \
    || fail "Your PHP is missing the extensions listed above." \
        "Install them with your package manager, then run this again."

# ------------------------------------------------------------------ Node
command -v node >/dev/null 2>&1 || fail "Node.js was not found on this computer." \
    "Install the LTS version, then run this again:" \
    "  https://nodejs.org/en/download"
step "[2/6] Node.js    $(node -v)"

# ------------------------------------------------------------------ Composer
COMPOSER_MODE=""
if command -v composer >/dev/null 2>&1; then
    COMPOSER_MODE="global"
elif [ -f composer.phar ]; then
    COMPOSER_MODE="phar"
fi
[ -n "$COMPOSER_MODE" ] || fail "Composer was not found on this computer." \
    "Install it, then run this again:" \
    "  https://getcomposer.org/download/"

run_composer() {
    if [ "$COMPOSER_MODE" = "global" ]; then
        composer "$@"
    else
        "$PHP" composer.phar "$@"
    fi
}

# ------------------------------------------------------------------ config
if [ ! -f .env ]; then
    step "[3/6] Config     creating .env from .env.example"
    cp .env.example .env
else
    step "[3/6] Config     .env already present"
fi

# ------------------------------------------------------------------ deps
# Composer has to run before anything calls artisan — artisan is the first
# thing that needs vendor/autoload.php, and without it every command dies.
if [ ! -f vendor/autoload.php ]; then
    step "[4/6] PHP deps   installing (this is the slow one)"
    run_composer install --no-interaction --prefer-dist --no-progress \
        || fail "composer install failed. Scroll up for the reason."
else
    step "[4/6] PHP deps   already installed"
fi

if ! grep -q '^APP_KEY=base64:' .env; then
    say "          generating application key"
    "$PHP" artisan key:generate --force --no-interaction || fail "Could not generate the application key."
fi

if [ ! -d node_modules ]; then
    step "[5/6] JS deps    installing"
    npm install --no-audit --no-fund || fail "npm install failed. Scroll up for the reason."
else
    step "[5/6] JS deps    already installed"
fi

if [ ! -f public/build/manifest.json ]; then
    say "          building front-end assets"
    npm run build || fail "npm run build failed. Scroll up for the reason."
fi

# ------------------------------------------------------------------ database
step "[6/6] Database   checking"
"$PHP" artisan app:setup --no-interaction || exit 1

# ------------------------------------------------------------------ serve
PORT=""
for p in 8000 8001 8002 8003 8004 8005 8006 8007 8008 8009 8010; do
    if ! (exec 3<>"/dev/tcp/127.0.0.1/$p") 2>/dev/null; then PORT="$p"; break; fi
    exec 3<&- 2>/dev/null || true
done
[ -n "$PORT" ] || fail "Ports 8000-8010 are all busy." \
    "Close whatever is using them, or start the server yourself with:" \
    "  php artisan serve --port=9000"

URL="http://127.0.0.1:$PORT"

echo
echo "  =========================================================="
echo "    Ready - $URL"
echo
echo "    Your browser opens in a moment. Leave this window open"
echo "    while you use the site; press Ctrl+C to stop the server."
echo "  =========================================================="
echo

(
    sleep 4
    if command -v open >/dev/null 2>&1; then open "$URL"
    elif command -v xdg-open >/dev/null 2>&1; then xdg-open "$URL"
    fi
) >/dev/null 2>&1 &

exec "$PHP" artisan serve --host=127.0.0.1 --port="$PORT"
