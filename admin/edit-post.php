<?php require_once __DIR__ . '/../partials/header.php'; ?>


    <section class="form__section">
    <div class="container form__section-container">

        <h2>Add Post</h2>

        <form action="" enctype="multipart/form-data">
            
            <input type="text" placeholder="Title">
            <select>
                <option value="1">Travel</option>
                <option value="1">Art</option>
                <option value="1">Science ant technology</option>
                <option value="1"></option>
                <option value="1"></option>
                <option value="1"></option>
            </select>
            <textarea rows="10" placeholder="Body"></textarea>
            <div class="form__control inline" >
                <input type="checkbox" id="is_featured" checked>
                <label for="is_featured">Featured </label>
            </div>
            <div class="form__control">
               <input type="file" id="thumbnail">
            <label for="thumbnail">Update Thumbnail</label>
            </div>
            
           
           
            <button type="submit" class="btn">Upadate Post</button>

            
        </form>
        </div>
    </section>

        

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
