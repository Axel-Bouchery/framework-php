<div class="page-top">
    <h1>Contacts</h1>
    <a class="btn" href="/contacts/create">Ajouter un contact</a>
</div>

<?php if (empty($contacts)): ?>
    <p>Aucun contact enregistre.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>E-mail</th>
                <th>Telephone</th>
                <th>Role</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($contacts as $contact): ?>
                <tr>
                    <td><?= e($contact['name']) ?></td>
                    <td><?= e($contact['email']) ?></td>
                    <td><?= e($contact['phone']) ?></td>
                    <td><?= e($contact['role']) ?></td>
                    <td><a href="/contacts/<?= e($contact['id']) ?>">Voir</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
