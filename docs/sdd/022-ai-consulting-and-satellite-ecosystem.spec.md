# Spec-022: Consultoría IA & Automatización + Ecosistema de Servicios Satélite

## Descripción
Posicionar a **Conycom** (`conycom.com`) como la sede corporativa e ingeniería matriz que respalda tanto su nueva línea estratégica de **Consultoría e Implementación de IA y Automatización para Empresas** como su **Ecosistema de Servicios Satélite** (plataformas SaaS y verticales especializadas con dominio o landing propia).

## Objetivos
1. **Nueva línea de Consultoría IA & Automatización (`/servicios` y Home):**
   - Incorporar en `/servicios` un **bloque destacado de ancho completo** por encima de la retícula de 4 servicios core (*ERPs a Medida*, *Middleware B2B*, *Productización SaaS*, *Rescate & SDD*).
   - Cubrir los dos vectores comerciales activos:
     - **IA Segura & Cerebro Corporativo:** Despliegues privados con cumplimiento RGPD (entornos empresariales o 100% locales) para empresas que no pueden exponer datos sensibles.
     - **Automatización Pragmática para Pymes:** Pequeños desarrollos ágiles, flujos inteligentes y agentes conectados a procesos reales con retorno rápido.
   - Reforzar en la Home (`home.blade.php`) el pilar de automatización hacia **IA & Orquestación Automatizada**, y corregir marcas Markdown literales (`**...**`) por etiquetas `<strong>`.

2. **Ecosistema de Servicios Satélite (`config/corporate.php` + `<x-satellite-ecosystem />`):**
   - Centralizar los servicios satélite en `config/corporate.php` bajo la clave `satellites`.
   - Crear el componente reutilizable `resources/views/components/satellite-ecosystem.blade.php` siguiendo la estética **Swiss Technical** (retícula 3×2 en desktop, bordes milimétricos, tipografía dual sans/mono, enlaces externos seguros con `target="_blank" rel="noopener noreferrer"`).
   - Renderizar el bloque **tanto en la Home (`/`) como en `/servicios`**.
   - Diferenciar claramente los dos productos del vertical deportivo:
     - **KX Compete** (`https://kxcompete.com/`): SaaS dedicado exclusivamente a la gestión y organización de competiciones deportivas (inscripciones, pesajes, sorteos, tatamis en vivo y retransmisión).
     - **Karate Xports** (`https://karate-xports.conycom.com/`): Solución integral / ERP federativo completo (licencias, clubes, titulaciones, arbitraje y competiciones).
   - Incorporar el resto de verticales del ecosistema:
     - **Licita Valencia** (`https://licita-valencia.es/`): Plataforma de alertas y seguimiento inteligente de licitaciones públicas por suscripción.
     - **BasicSoft Club** (`https://basicsoftclub.es`): Software de gestión integral para clubes deportivos y asociaciones.
     - **Top-Pharma ERP** (`https://top-pharma.es`): ERP Cloud de misión crítica para la distribución mayorista farmacéutica (FEFO, SEVeM, Fedicom v3).
     - **IA & Automatización Pymes** (enlace interno a `/contacto`, estado `NUEVA LÍNEA // CONSULTORÍA`): Puente comercial directo mientras se lanza su dominio dedicado.

3. **Actualización de Portafolio (`app/Http/Controllers/ProjectController.php`):**
   - Añadir **Licita Valencia** (`010/LV`, `https://licita-valencia.es/`) al catálogo de proyectos.
   - Precisar en `009/KX` (*KX Compete*) su rol como SaaS puro de competiciones (`https://kxcompete.com/`) diferenciado de la plataforma integral *Karate Xports*.

## Criterios de Aceptación
- [x] `config/corporate.php` define la clave `satellites` con las 6 entradas (5 plataformas externas + línea de IA & Automatización Pymes).
- [x] El componente `<x-satellite-ecosystem />` se renderiza tanto en `/` como en `/servicios` con estética Swiss Technical y enlaces correctos (`licita-valencia.es`, `kxcompete.com`, `karate-xports.conycom.com`, `basicsoftclub.es`, `top-pharma.es`).
- [x] `/servicios` muestra el bloque destacado ancho de **Consultoría IA & Automatización Empresarial** por encima de los 4 servicios core.
- [x] `/proyectos` incluye **Licita Valencia** (`010/LV`) y mantiene diferenciados `KX Compete` y `Karate Xports`.
- [x] Tests feature validan `/`, `/servicios` y `/proyectos`.
- [x] `vendor/bin/pint --test`, `php artisan test` y `npm run build` pasan sin errores.
