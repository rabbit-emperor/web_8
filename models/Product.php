<?php
class Product {
    public $id;
    public $name;
    public $price;
    public $description;
    public $category;      
    public $contact_email;  

    public function __construct($data) {
        $this->id = $data['id'] ?? null;
        $this->name = $data['name'] ?? '';
        $this->price = $data['price'] ?? 0;
        $this->description = $data['description'] ?? '';
        $this->category = $data['category'] ?? 'electronics';
        $this->contact_email = $data['contact_email'] ?? ''; 
    }
}