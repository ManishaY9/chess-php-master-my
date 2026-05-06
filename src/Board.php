<?php

require_once __DIR__ . '/Bishop.php';
require_once __DIR__ . '/King.php';
require_once __DIR__ . '/Knight.php';
require_once __DIR__ . '/Pawn.php';
require_once __DIR__ . '/Queen.php';
require_once __DIR__ . '/Rook.php';

class Board {
    private $figures = [];

    public function __construct() {
        $this->figures['a'][1] = new Rook(false);
        $this->figures['b'][1] = new Knight(false);
        $this->figures['c'][1] = new Bishop(false);
        $this->figures['d'][1] = new Queen(false);
        $this->figures['e'][1] = new King(false);
        $this->figures['f'][1] = new Bishop(false);
        $this->figures['g'][1] = new Knight(false);
        $this->figures['h'][1] = new Rook(false);

        $this->figures['a'][2] = new Pawn(false);
        $this->figures['b'][2] = new Pawn(false);
        $this->figures['c'][2] = new Pawn(false);
        $this->figures['d'][2] = new Pawn(false);
        $this->figures['e'][2] = new Pawn(false);
        $this->figures['f'][2] = new Pawn(false);
        $this->figures['g'][2] = new Pawn(false);
        $this->figures['h'][2] = new Pawn(false);

        $this->figures['a'][7] = new Pawn(true);
        $this->figures['b'][7] = new Pawn(true);
        $this->figures['c'][7] = new Pawn(true);
        $this->figures['d'][7] = new Pawn(true);
        $this->figures['e'][7] = new Pawn(true);
        $this->figures['f'][7] = new Pawn(true);
        $this->figures['g'][7] = new Pawn(true);
        $this->figures['h'][7] = new Pawn(true);

        $this->figures['a'][8] = new Rook(true);
        $this->figures['b'][8] = new Knight(true);
        $this->figures['c'][8] = new Bishop(true);
        $this->figures['d'][8] = new Queen(true);
        $this->figures['e'][8] = new King(true);
        $this->figures['f'][8] = new Bishop(true);
        $this->figures['g'][8] = new Knight(true);
        $this->figures['h'][8] = new Rook(true);
    }
    public function hasPiece($x, $y) {
    return isset($this->figures[$x][$y]);
}

public function getPiece($x, $y) {
    return $this->figures[$x][$y] ?? null;
}
public function isPathClearStraight($xFrom, $yFrom, $xTo, $yTo) {
    if ($xFrom === $xTo) {
        $step = $yTo > $yFrom ? 1 : -1;
        for ($y = $yFrom + $step; $y != $yTo; $y += $step) {
            if ($this->hasPiece($xFrom, $y)) return false;
        }
        return true;
    }

    if ($yFrom === $yTo) {
        $fromX = ord($xFrom);
        $toX   = ord($xTo);
        $step  = $toX > $fromX ? 1 : -1;

        for ($x = $fromX + $step; $x != $toX; $x += $step) {
            if ($this->hasPiece(chr($x), $yFrom)) return false;
        }
        return true;
    }

    return false;
}

// Check diagonal path (bishop/queen)
public function isPathClearDiagonal($xFrom, $yFrom, $xTo, $yTo) {
    $fromX = ord($xFrom);
    $toX   = ord($xTo);

    $dx = $toX > $fromX ? 1 : -1;
    $dy = $yTo > $yFrom ? 1 : -1;

    $x = $fromX + $dx;
    $y = $yFrom + $dy;

    while ($x != $toX && $y != $yTo) {
        if ($this->hasPiece(chr($x), $y)) return false;
        $x += $dx;
        $y += $dy;
    }
    return true;
}
    public function move1($move) {
        if (!preg_match('/^([a-h])(\d)-([a-h])(\d)$/', $move, $match)) {
            throw new \Exception("Incorrect move");
        }

        $xFrom = $match[1];
        $yFrom = $match[2];
        $xTo   = $match[3];
        $yTo   = $match[4];

        if (isset($this->figures[$xFrom][$yFrom])) {
            $this->figures[$xTo][$yTo] = $this->figures[$xFrom][$yFrom];
        }
        unset($this->figures[$xFrom][$yFrom]);
    }

    public function dump() {
        $alphabet = ['a', 'b', 'c', 'd', 'e', 'f', 'g', 'h'];
        for ($y = 8; $y >= 1; $y--) {
            echo "$y ";
            foreach ($alphabet as $x) {
                if (isset($this->figures[$x][$y])) {
                    echo $this->figures[$x][$y];
                } else {
                    echo '-';
                }
            }
            echo "\n";
        }
        echo "  abcdefgh\n";
    }
    public function move($move) {
        if (!preg_match('/^([a-h])([1-8])-([a-h])([1-8])$/', $move, $match)) {
            throw new \Exception("Incorrect move format: $move");
        }

        $xFrom = $match[1];
        $yFrom = (int)$match[2];
        $xTo   = $match[3];
        $yTo   = (int)$match[4];

        // check piece exists at source
        $piece = $this->getPiece($xFrom, $yFrom);
        if (!$piece) {
            throw new \Exception("No piece at source");
        }
        $target = $this->getPiece($xTo, $yTo);

        $piece = $this->figures[$xFrom][$yFrom];
        // prevent capturing same color
        if ($target && $target->isBlack() === $piece->isBlack()) {
            throw new \Exception("Cannot capture own piece");
        }
        // validate move for this piece
       if (!$piece->canMove($xFrom, $yFrom, $xTo, $yTo, $this)) {
        throw new \Exception("Invalid move");
    }

        // execute the move
       $this->figures[$xTo][$yTo] = $piece;
        unset($this->figures[$xFrom][$yFrom]);
    }
}