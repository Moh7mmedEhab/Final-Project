<?php

require_once __DIR__ . '/db.php';


function getCategories(bool $activeOnly = true): array {
    $sql = 'SELECT * FROM categories'
        . ($activeOnly ? ' WHERE active = 1' : '')
        . ' ORDER BY sort_order, name';

    return db()->query($sql)->fetchAll();
}


function getCategoryBySlug(string $slug): ?array {
    $st = db()->prepare('SELECT * FROM categories WHERE slug = :s LIMIT 1');
    $st->execute(['s' => $slug]);
    return $st->fetch() ?: null;
}


function getProducts(string $category = '', string $search = '', string $sort = 'default'): array {
    $sql    = 'SELECT * FROM products WHERE 1 = 1';
    $params = [];

    if ($category) {
        $sql           .= ' AND category = :cat';
        $params['cat']  = $category;
    }

    if ($search) {
        $sql           .= ' AND (name LIKE :q OR description LIKE :q2)';
        $params['q']    = "%{$search}%";
        $params['q2']   = "%{$search}%";
    }

    switch ($sort) {
        case 'price_asc':  $sql .= ' ORDER BY price ASC';   break;
        case 'price_desc': $sql .= ' ORDER BY price DESC';  break;
        case 'rating':     $sql .= ' ORDER BY rating DESC'; break;
        default:           $sql .= ' ORDER BY id ASC';      break;
    }

    $st = db()->prepare($sql);
    $st->execute($params);
    return $st->fetchAll();
}


function getProductById(int $id): ?array {
    $st = db()->prepare('SELECT * FROM products WHERE id = :id LIMIT 1');
    $st->execute(['id' => $id]);
    return $st->fetch() ?: null;
}


function getRelatedProducts(int $excludeId, string $category, int $limit = 4): array {
    $st = db()->prepare(
        'SELECT * FROM products WHERE id != :id AND category = :cat ORDER BY RAND() LIMIT :lim'
    );
    $st->bindValue(':id',  $excludeId, PDO::PARAM_INT);
    $st->bindValue(':cat', $category);
    $st->bindValue(':lim', $limit,     PDO::PARAM_INT);
    $st->execute();
    return $st->fetchAll();
}
