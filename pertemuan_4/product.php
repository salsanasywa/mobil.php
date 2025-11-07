<?php
class Product{
    //deklarasi variabel
    private string $name;
    private float $harga;

    function __construct(string $name, float $harga)
    {
        $this->name = $name;
        $this->harga = $harga;
    }

    public function getName(): string
    {
        return $this->name;
    }
    public function getHarga(): float
    {
        return $this->harga;
    }
}
