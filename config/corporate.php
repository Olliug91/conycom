<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Corporate Identity
    |--------------------------------------------------------------------------
    |
    | This file contains the centralized data for Conconectivdad y Comunicaciones
    | S.L. to ensure consistency across the website (footer, contact, etc.).
    |
    */

    'name' => 'CONECTIVIDAD Y COMUNICACIONES S.L.',
    'email' => 'guille@conycom.com',
    'email_secondary' => 'guillermo.tudela@conycom.com',
    'phone' => '676362738',
    'phone_formatted' => '+34 676 36 27 38',
    'address' => 'Camino Nuevo Picaña 5 22, 46014 Valencia',
    'city' => 'Valencia',
    'zip' => '46014',
    'linkedin' => 'https://linkedin.com/company/conycom', // Global Placeholder
    'maps_link' => 'https://www.google.com/maps/search/?api=1&query=Camino+Nuevo+Pica%C3%B1a+5+22+46014+Valencia',

    // Datos Legales (LSSI)
    'cif' => 'B96775242', // User will need to fill this
    'registry_info' => 'Inscrita en el Registro Mercantil de Valencia, al Tomo XXX, Folio XXX, Hoja V-XXXXXX.',

    /*
    |--------------------------------------------------------------------------
    | Visual Assets
    |--------------------------------------------------------------------------
    */
    'logo' => 'storage/img/logo.png', // Corrected for storage:link
    'logo_alt' => 'CONYCOM Logo',
    'logo_height_nav' => 'h-20', // Tailwind height class
    'logo_height_footer' => 'h-16',
    'social_image' => 'storage/img/social_og.png', // Spec-017
    'analytics_id' => env('GOOGLE_ANALYTICS_ID'), // Spec-018
    /*
    |--------------------------------------------------------------------------
    | The Team (Spec-015)
    |--------------------------------------------------------------------------
    */
    'team' => [
        'founder' => [
            'name' => 'Guillermo Tudela Soler',
            'role' => 'Fundador & Legado Estratégico',
            'vision' => 'Desde 1996 construyendo la base de nuestra fiabilidad hoy.',
            'image' => 'storage/img/guille_padre.jpg',
            'linkedin' => 'https://www.linkedin.com/in/guillermo-tudela-soler-9451b4226/',
        ],
        'lead' => [
            'name' => 'Guillermo Tudela Marco',
            'role' => 'Dirección Técnica & Innovation',
            'vision' => 'Liderando la evolución hacia el SDD y la automatización proactiva.',
            'image' => 'storage/img/guille.jpg',
            'linkedin' => 'https://linkedin.com/in/guillermo-tudela',
        ],
        'advisor' => [
            'name' => 'Javier Cuervas María',
            'role' => 'Estrategia Comercial & Desarrollo de Negocio',
            'vision' => 'Conectando la excelencia técnica con oportunidades de negocio sólidas y sostenibles.',
            'image' => 'storage/img/javier.jpg',
            'linkedin' => 'https://www.linkedin.com/in/javiercuervas/',
        ],
        'collaborator' => [
            'name' => 'Belén García Miranda',
            'role' => 'Estrategia de Marketing & Diseño (Betopeer)',
            'vision' => 'Transformando la complejidad técnica en experiencias visuales memorables.',
            'image' => 'storage/img/belen.jpg',
            'linkedin' => 'https://www.linkedin.com/in/bel%C3%A9n-garc%C3%ADa-miranda-14060212/',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Satellite Services & Vertical Ecosystem (Spec-022)
    |--------------------------------------------------------------------------
    */
    'satellites' => [
        [
            'code' => 'SAT/01',
            'badge' => 'Suscripción // Nuevo',
            'name' => 'Licita Valencia',
            'tagline' => 'Inteligencia en Licitaciones Públicas',
            'description' => 'Servicio de suscripción con alertas tempranas y filtrado inteligente de licitaciones públicas. Detecta oportunidades de contratación relevantes para tu empresa sin perder horas rastreando boletines.',
            'url' => 'https://licita-valencia.es/',
            'display_url' => 'licita-valencia.es',
            'external' => true,
            'tags' => ['#Licitaciones', '#Suscripción', '#Alertas'],
        ],
        [
            'code' => 'SAT/02',
            'badge' => 'SaaS // Competiciones',
            'name' => 'KX Compete',
            'tagline' => 'SaaS de Gestión de Competiciones',
            'description' => 'Plataforma SaaS dedicada exclusivamente a la organización de campeonatos deportivos: inscripciones, pesajes, sorteos, control de tatamis en tiempo real, scoring y retransmisión en vivo.',
            'url' => 'https://kxcompete.com/',
            'display_url' => 'kxcompete.com',
            'external' => true,
            'tags' => ['#SaaS', '#Competiciones', '#RealTime'],
        ],
        [
            'code' => 'SAT/03',
            'badge' => 'Plataforma Integral',
            'name' => 'Karate Xports',
            'tagline' => 'ERP Federativo Completo',
            'description' => 'Ecosistema completo para federaciones deportivas. Centraliza licencias, clubes, titulaciones, arbitraje, facturación y toda la operativa federativa junto con el motor de competiciones.',
            'url' => 'https://karate-xports.conycom.com/',
            'display_url' => 'karate-xports.conycom.com',
            'external' => true,
            'tags' => ['#ERP', '#Federaciones', '#Gestión'],
        ],
        [
            'code' => 'SAT/04',
            'badge' => 'SaaS // Clubes',
            'name' => 'BasicSoft Club',
            'tagline' => 'Gestión para Clubes y Asociaciones',
            'description' => 'Software especializado en la operativa diaria de clubes deportivos, gimnasios y asociaciones: gestión de socios, cuotas, control de asistencia y comunicaciones automatizadas.',
            'url' => 'https://basicsoftclub.es',
            'display_url' => 'basicsoftclub.es',
            'external' => true,
            'tags' => ['#SaaS', '#Clubes', '#Asociaciones'],
        ],
        [
            'code' => 'SAT/05',
            'badge' => 'ERP // Pharma',
            'name' => 'Top-Pharma ERP',
            'tagline' => 'Distribución Mayorista Farmacéutica',
            'description' => 'ERP Cloud de misión crítica validado en producción: trazabilidad unitaria FEFO, verificación instantánea SEVeM y servidor telemático Fedicom v3 de alta disponibilidad.',
            'url' => 'https://top-pharma.es',
            'display_url' => 'top-pharma.es',
            'external' => true,
            'tags' => ['#ERP', '#Fedicom_v3', '#SEVeM'],
        ],
        [
            'code' => 'SAT/06',
            'badge' => 'Consultoría // Activa',
            'name' => 'Automatización IA Pymes',
            'tagline' => 'Implementación Práctica de IA',
            'description' => 'Desarrollos ágiles de automatización con IA y despliegues privados RGPD adaptados a pymes. Operativa directa desde Conycom mientras desplegamos su plataforma dedicada.',
            'route' => 'contacto',
            'display_url' => 'Solicitar diagnóstico',
            'external' => false,
            'tags' => ['#IA_Segura', '#Automatización', '#Pymes'],
        ],
    ],
];
