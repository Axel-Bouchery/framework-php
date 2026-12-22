<h1>Ajouter un contact</h1>

<form method="POST" action="/contacts">
    <div class="form-group">
        <label for="name">Nom</label>
        <input id="name" name="name" type="text" value="<?= e($old['name'] ?? '') ?>" required>
        <?php if (!empty($errors['name'])): ?>
            <div class="error"><?= e($errors['name']) ?></div>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="email">E-mail</label>
        <input id="email" name="email" type="email" value="<?= e($old['email'] ?? '') ?>" required>
        <?php if (!empty($errors['email'])): ?>
            <div class="error"><?= e($errors['email']) ?></div>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="phone">Telephone</label>
        <input id="phone" name="phone" type="text" value="<?= e($old['phone'] ?? '') ?>">
        <?php if (!empty($errors['phone'])): ?>
            <div class="error"><?= e($errors['phone']) ?></div>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="role">Role</label>
        <input id="role" name="role" type="text" value="<?= e($old['role'] ?? '') ?>">
    </div>

    <div class="actions">
        <button class="btn" type="submit">Enregistrer</button>
        <a class="btn btn-outline" href="/contacts">Annuler</a>
    </div>
</form>
