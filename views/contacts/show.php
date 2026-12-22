<h1><?= e($contact['name']) ?></h1>

<dl>
    <dt>Identifiant</dt>
    <dd><?= e($contact['id']) ?></dd>

    <dt>E-mail</dt>
    <dd><?= e($contact['email']) ?></dd>

    <dt>Telephone</dt>
    <dd><?= e($contact['phone'] !== '' ? $contact['phone'] : 'Non renseigne') ?></dd>

    <dt>Role</dt>
    <dd><?= e($contact['role'] !== '' ? $contact['role'] : 'Non renseigne') ?></dd>
</dl>

<div class="actions">
    <form method="POST" action="/contacts/<?= e($contact['id']) ?>/delete">
        <button class="btn btn-danger" type="submit">Supprimer</button>
    </form>
    <a class="btn btn-outline" href="/contacts">Retour</a>
</div>
