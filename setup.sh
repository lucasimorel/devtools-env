#!/bin/bash

echo ""
echo "╔══════════════════════════════════════════╗"
echo "║       devtools-env — lucasimorel         ║"
echo "║   PHP 8.1 + Apache + MySQL + CloudBeaver ║"
echo "╚══════════════════════════════════════════╝"
echo ""

# Cria pasta de projetos se não existir
mkdir -p www
echo "✔ Pasta ./www criada"

# Cria index.php de boas-vindas se não existir
if [ ! -f www/index.php ]; then
cat > www/index.php << 'PHP'
<?php
echo "<h1>🐳 devtools-env funcionando!</h1>";
echo "<p>PHP " . phpversion() . " + Apache + MySQL prontos.</p>";
echo "<p><a href='phpinfo.php'>Ver phpinfo()</a></p>";
PHP
echo "✔ Arquivo www/index.php criado"
fi

# Sobe os containers
echo ""
echo "⬇  Baixando imagens (pode demorar na primeira vez)..."
docker compose up -d

echo ""
echo "✅ Tudo pronto!"
echo ""
echo "  🌐 Aplicação PHP  → http://localhost:8080"
echo "  🗄  CloudBeaver    → http://localhost:8978"
echo "  🔌 MySQL           → 127.0.0.1:3306"
echo ""
echo "  Usuário MySQL: dev  |  Senha: dev123"
echo "  Banco padrão: meu_banco"
echo ""
echo "  Coloque seus projetos PHP em: ./www/"
echo ""
