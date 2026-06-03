# 🧮 Calculadora CI

[![PHP Continuous Integration](https://github.com/natasisa1-lang/natalia-pe-a-juan-manuel-sanchez-calculadora-ci/actions/workflows/php-ci.yml/badge.svg)](https://github.com/natasisa1-lang/natalia-pe-a-juan-manuel-sanchez-calculadora-ci/actions/workflows/php-ci.yml)
![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=flat&logo=php&logoColor=white)
![PHPUnit](https://img.shields.io/badge/PHPUnit-10.x-blue?style=flat)
![Tests](https://img.shields.io/badge/tests-5%20passing-brightgreen?style=flat)
![License](https://img.shields.io/badge/license-MIT-green?style=flat)

> **Parcial 2 — Desarrollo de Software II**
> Pipeline de Integración Continua con GitHub Actions + TDD en PHP

---

## 👩‍💻 Integrantes

| Nombre | Usuario GitHub |
|---|---|
| Natalia Peña | [@natasisa1-lang](https://github.com/natasisa1-lang) |
| Juan Manuel Sánchez | — |

---

## 🗂️ Estructura del proyecto

```
natalia-pe-a-juan-manuel-sanchez-calculadora-ci/
│
├── .github/
│   └── workflows/
│       └── php-ci.yml          ← Pipeline de CI
│
├── src/
│   └── Calculadora.php         ← Lógica de negocio
│
├── tests/
│   └── CalculadoraTest.php     ← Suite de pruebas unitarias
│
├── composer.json
└── README.md
```

---

## ✅ Pruebas implementadas

| # | Test | Descripción | Estado |
|---|------|-------------|--------|
| 1 | `testSuma` | Verifica 2 + 3 = 5 | ✅ |
| 2 | `testResta` | Verifica 4 − 3 = 1 | ✅ |
| 3 | `testMultiplicacion` | Verifica 4 × 3 = 12 | ✅ |
| 4 | `testDivision` | Verifica 6 ÷ 3 = 2 | ✅ |
| 5 | `testDivisionPorCeroLanzaExcepcion` | Lanza `InvalidArgumentException` al dividir por 0 | ✅ |

---

## 🔄 Flujo TDD aplicado

```
RED  →  GREEN  →  REFACTOR
```

1. **RED** — Se escribe `testDivision()` antes de implementar `dividir()`. El pipeline falla en rojo.
2. **GREEN** — Se implementa `return $a / $b;`. El pipeline pasa a verde.
3. **RED** — Se añade `testDivisionPorCeroLanzaExcepcion()`. Falla de nuevo porque no hay guard.
4. **GREEN** — Se añade el `if ($b == 0) throw new \InvalidArgumentException(...)`. Todo verde.

---

## 🚀 Cómo clonar y ejecutar localmente

### Requisitos previos

- PHP >= 8.2
- Composer

### Pasos

```bash
# 1. Clonar el repositorio
git clone https://github.com/natasisa1-lang/natalia-pe-a-juan-manuel-sanchez-calculadora-ci.git
cd natalia-pe-a-juan-manuel-sanchez-calculadora-ci

# 2. Instalar dependencias
composer install

# 3. Correr las pruebas
./vendor/bin/phpunit tests
```

### Resultado esperado

```
PHPUnit 10.x by Sebastian Bergmann and contributors.

.....                                                               5 / 5 (100%)

Time: 00:00.012, Memory: 6.00 MB

OK (5 tests, 5 assertions)
```

---

## ⚙️ Pipeline de CI — GitHub Actions

El archivo `.github/workflows/php-ci.yml` se activa automáticamente en cada `push` o `pull_request` a las ramas `main` y `desarrollo`. Realiza los siguientes pasos:

1. 📥 Descarga el código del repositorio
2. 🐘 Configura PHP 8.2 con extensiones `mbstring` y `xml`
3. 📦 Instala dependencias con Composer
4. 🧪 Ejecuta PHPUnit sobre la carpeta `tests/`

---

## 🔗 URL del repositorio

```
https://github.com/natasisa1-lang/natalia-pe-a-juan-manuel-sanchez-calculadora-ci
```
