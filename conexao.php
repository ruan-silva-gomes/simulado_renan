<?php
$conn = mysqli_connect("localhost", "root", "", "petshop_db");

if (!$conn) {
    echo "deu erro";
} else {
    echo "deu certo";
}
