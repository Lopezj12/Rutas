<?php

namespace App\Interfaces;

interface RutaInterface
{
    public function calcular($data);
    public function getRutas();
    public function getRutaById($id);
}