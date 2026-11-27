
<?php
include_once 'conf.php';

if (isset($_POST['change_password'])) {
    $token = $_POST['token'];
    $password = $_POST['password'];
    $token_hash = hash('sha256', $token);
    $stmt = mysqli_prepare($db, "SELECT id FROM users WHERE reset_token = ? AND reset_expires > NOW()");
    mysqli_stmt_bind_param($stmt, "s", $token_hash);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $user_id);
    $user_found = mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    if ($user_found) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $update = mysqli_prepare($db, "UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?");
        mysqli_stmt_bind_param($update, "si", $password_hash, $user_id);
        mysqli_stmt_execute($update);
        mysqli_stmt_close($update);
        header('Location: ../login.php');
        echo "Пароль изменён";
    } else {
        echo "Ссылка недействительна";
    }

} else if (isset($_GET['token'])) {
    $token = $_GET['token'];
    $token_hash = hash('sha256', $token);
    $stmt = mysqli_prepare($db, "SELECT id FROM users WHERE reset_token = ? AND reset_expires > NOW()");
    mysqli_stmt_bind_param($stmt, "s", $token_hash);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $user_id);
    $user_found = mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    if ($user_found) {
        ?>
        <h2>Новый пароль</h2>
        <form action="reset-password.php" method="post">
            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token, ENT_QUOTES, 'UTF-8'); ?>">
            <label>Введите новый пароль</label>
            <input type="password" name="password" required>
            <button type="submit" name="change_password">Сохранить пароль</button>
        </form>
        <?php
    } else {
        echo "Ссылка недействительна";
    }
} else {
    echo "Ошибка";
}
?>
