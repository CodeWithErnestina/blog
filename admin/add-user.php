<?php require_once __DIR__ . '/../partials/header.php'; ?>


    <section class="form__section">
    <div class="container form__section-container">

        <h2>Add User</h2>

        <div class="alert__message error">
            <p>This is an error</p>
        </div>

        <form action="" enctype="multipart/form-data">
            <input type="text" placeholder="First Name">
            <input type="text" placeholder="Last Name">
            <input type="text" placeholder="Username">
            <input type="email" placeholder="Email">
            <input type="password" placeholder="Create Password">
            <input type="password" placeholder="Confirm Password">
            <select>
                <option value="0">Author</option>
                <option value="1">Admin</option>
            </select>

            <div class="form__control">
                <label for="avatar">User Avatar</label>
                <input type="file" id="avatar">
            </div>

            <button type="submit" class="btn">Sign Up</button>

            <small>
                Already have an account?
                <a href="signin.html">Sign In</a>
            </small>
        </form>
        </div>
    </section>

        

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
