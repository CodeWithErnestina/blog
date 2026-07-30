<?php require_once __DIR__ . '/../partials/header.php'; ?>


    <section class="form__section">
    <div class="container form__section-container">

        <h2>Add Category</h2>

        <div class="alert__message error">
            <p>This is an error</p>
        </div>

        <form action=""   enctype="multipart/form-data">
            
            <input type="text" placeholder="Title">
            <textarea rows="4" placeholder="Description"></textarea>
            <button type="submit" class="btn">Add category</button>

            
        </form>

        

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
