#!/bin/bash
# Verificación de Refactorización CSS

echo "================================"
echo "📋 Verificación de CSS Refactorizado"
echo "================================"
echo ""

# Contar archivos CSS
CSS_FILES=$(find ./public/css -name "*.css" | wc -l)
echo "✅ Archivos CSS encontrados: $CSS_FILES"
echo ""

# Listar archivos
echo "📁 Archivos CSS:"
ls -1 ./public/css/*.css | sed 's|./public/css/||'
echo ""

# Contar líneas por archivo
echo "📊 Líneas de código por archivo:"
wc -l ./public/css/_*.css | tail -1 | awk '{print "Total: " $1 " líneas"}'
echo ""

# Verificar que style.css importa todos los módulos
echo "🔗 Verificando importaciones en style.css:"
IMPORTS=$(grep -c "@import url" ./public/css/style.css)
echo "Encontradas $IMPORTS importaciones"
echo ""

# Lista de archivos que deberían existir
echo "✓ Verificando archivos requeridos:"
REQUIRED_FILES=(
    "_base.css"
    "_layout.css"
    "_typography.css"
    "_components.css"
    "_tables.css"
    "_dashboard.css"
    "_ticket_details.css"
    "_login.css"
    "_utilities.css"
    "_login-consultar.css"
    "_show-ticket.css"
    "_consultar-detalle.css"
    "_tickets-internos.css"
    "_workers.css"
    "_tutorial.css"
    "_forms.css"
)

for file in "${REQUIRED_FILES[@]}"; do
    if [ -f "./public/css/$file" ]; then
        echo "  ✅ $file"
    else
        echo "  ❌ $file (FALTA)"
    fi
done

echo ""
echo "================================"
echo "✨ Verificación completada"
echo "================================"