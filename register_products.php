<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="php">

    <form class="form-signin" action="add_products.php" method="post">
        <h1 class="h3 mb-3 font-weight-normal">Register Products</h1>

        <label for="inputEmail" class="sr-only">Title</label>
        <input type="text" id="inputEmail" class="form-control" placeholder="Title" name="title"  required autofocus>

        <label for="inputEmail" class="sr-only">Description</label>
        <input type="text" id="inputEmail" class="form-control" placeholder="Description" name="description"  required autofocus>

        <label for="inputEmail" class="sr-only">Price</label>
        <input type="text" id="inputEmail" class="form-control" placeholder="Price" name="price"  required autofocus>

         <button class="btn btn-lg btn-primary bt-block" type="submit" name="submit">Register</button>

        <small>Back to dashboard<a href="dashboard2.php">Dashboard</a></small>

    </form>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>