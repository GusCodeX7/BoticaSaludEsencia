<?php
function nombreBase($forma) {
    if ($forma == 'Jarabe' || $forma == 'Gotas') return 'Frasco';
    if ($forma == 'Crema' || $forma == 'Gel') return 'Tubo';
    if ($forma == 'Polvo') return 'Sobre';
    if ($forma == 'Inyectable') return 'Ampolla';
    return 'Unidad';
}
function presentaciones($m) {
    $lista = ['unidad' => nombreBase($m['forma'])];
    if ($m['precio_blister'] > 0) $lista['blister'] = 'Blíster';
    if ($m['precio_caja'] > 0) $lista['caja'] = 'Caja';
    return $lista;
}
function precioPresentacion($m, $tipo) {
    if ($tipo == 'caja') return $m['precio_caja'];
    if ($tipo == 'blister') return $m['precio_blister'];
    return $m['precio'];
}
