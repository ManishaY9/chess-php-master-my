<?php

require_once __DIR__ . '/Figure.php';

class Knight extends Figure {
    public function __toString() {
        return $this->isBlack ? '♞' : '♘';
    }
}
