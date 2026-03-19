<?php

require_once __DIR__ . '/../config/config_db.php';
require_once __DIR__ . '/../models/review.php';
require_once __DIR__ . '/../models/book.php';

$books = getAllBooksWithReviews($conn);

require_once __DIR__ . '/../views/frontoffice/home/index.php';