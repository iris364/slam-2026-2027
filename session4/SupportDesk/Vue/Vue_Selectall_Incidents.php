<?php foreach ($lesIncidents as $incident): ?>


    <tr>
        <td><?php echo $incident['id']; ?></td>
        <td><?php echo htmlspecialchars($incident['titre'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?php echo htmlspecialchars($incident['priorite'], ENT_QUOTES, 'UTF-8'); ?></td>
    </tr>


<?php endforeach; ?>