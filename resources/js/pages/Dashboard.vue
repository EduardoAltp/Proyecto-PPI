<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';

defineProps<{ esAdmin: boolean }>();
const user = usePage().props.auth.user;

const clienteLinks = [
    { titulo: 'Mis citas', desc: 'Consulta, reprograma o cancela.', href: '/citas' },
    { titulo: 'Agendar cita', desc: 'Prueba de manejo o visita.', href: '/citas/create' },
    { titulo: 'Favoritos', desc: 'Tus autos guardados.', href: '/favoritos' },
];
const adminLinks = [
    { titulo: 'Inventario', desc: 'Registrar, editar y eliminar autos.', href: '/admin/autos' },
    { titulo: 'Marcas', desc: 'Catálogo de marcas.', href: '/admin/marcas' },
    { titulo: 'Modelos', desc: 'Catálogo de modelos.', href: '/admin/modelos' },
    { titulo: 'Citas', desc: 'Ver y cambiar el estatus.', href: '/admin/citas' },
];
</script>

<template>
    <Head title="Menú principal" />
    <AppLayout>
        <div class="p-6">
            <h1 class="text-2xl font-semibold">Hola, {{ user.name }}</h1>
            <p class="mb-6 text-muted-foreground">
                {{ esAdmin ? 'Panel de administración' : 'Bienvenido al concesionario' }}
            </p>

            <div class="grid gap-4 md:grid-cols-3">
                <a href="/" class="rounded-xl border p-4 hover:bg-accent">
                    <h2 class="font-medium">Catálogo</h2>
                    <p class="text-sm text-muted-foreground">Explora y filtra los autos.</p>
                </a>
                <a v-for="l in (esAdmin ? adminLinks : clienteLinks)" :key="l.href" :href="l.href"
                   class="rounded-xl border p-4 hover:bg-accent">
                    <h2 class="font-medium">{{ l.titulo }}</h2>
                    <p class="text-sm text-muted-foreground">{{ l.desc }}</p>
                </a>
            </div>
        </div>
    </AppLayout>
</template>