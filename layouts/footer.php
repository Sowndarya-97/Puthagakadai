<!-- PAGE JS -->
 <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<?php

if (!empty($pageJs)) {

    foreach ($pageJs as $js) {

        echo '<script src="js/' . $js . '"></script>';
    }
}

?>

</body>
</html>