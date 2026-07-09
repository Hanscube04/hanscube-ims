<?php
/**
 * Category Model (OOP: Inheritance)
 */
class Category extends Model {
    protected string $table = 'categories';

    public function getAll(): array {
        return $this->findAll([], 'name ASC');
    }
}
