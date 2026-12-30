    <main>
        <div class=".container-fluid my-4 mx-3">
            <h2>Prêts en retard</h2>
            <?php if(count($prets) == 0){ ?>
                <div class="alert theme-warning" role="alert">
                    <p>Aucun prêt</p>
                </div>
            <?php }
                ?>
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                    <th>Emprunteur</th>
                    <th>Equipement</th>
                    <th>Date de sortie</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($prets as $pret): ?>
                    <tr>
                        <td><?= e($pret['emprunteur']) ?></td>
                        <td><?= e($pret['equipement_designation']) ?></td>
                        <td><?= e($pret['date_sortie']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            
        </div>
    </main>
