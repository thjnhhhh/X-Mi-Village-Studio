<?php
require_once __DIR__ . '/settings.php';

$currentPage = 'about.php';

$config = getDatabaseConfig();
$conn = new mysqli(
    $config['host'],
    $config['username'],
    $config['password'],
    $config['database'],
    (int) $config['port']
);
$conn->set_charset($config['charset']);

$members = $conn->query('SELECT * FROM members ORDER BY id')->fetch_all(MYSQLI_ASSOC);

$contributions = [];
foreach ($conn->query('SELECT member_id, part, description FROM contributions') as $row) {
    $contributions[$row['member_id']][$row['part']] = $row['description'];
}

$quotes = [];
foreach ($conn->query('SELECT member_id, lang, quote FROM quotes') as $row) {
    $quotes[$row['member_id']][$row['lang']] = $row['quote'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Meet the team behind Xì Mi Village Studio and learn about our contributions, interests and project values.">
    <title>Xì Mi Village Studio | About Us</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <a class="skip-link" href="#main-content">Skip to main content</a>

    <?php require __DIR__ . '/includes/header.php'; ?>

    <main id="main-content" class="content">

        <section class="home-section">
            <h2>Group Information</h2>
            <ul class="group-info-list">
                <li>Group Name: Xì Mi Village Studio</li>
                <li>Class Schedule:
                    <ul>
                        <li>Day: Thursday</li>
                        <li>Time: 07:00 AM – 10:00 AM</li>
                        <li>Room: 7F – Taichung</li>
                    </ul>
                </li>
            </ul>
        </section>

        <section class="home-section">
            <h2>Member Contributions &amp; Quotes</h2>

            <dl class="member-list">
                <?php foreach ($members as $m): ?>
                <dt>
                    <?php echo htmlspecialchars($m['full_name']); ?>
                    <span class="member-id">ID: <?php echo htmlspecialchars($m['student_id']); ?></span>
                </dt>
                <dd>
                    <p><strong>Part 1 Contribution:</strong> <?php echo htmlspecialchars($contributions[$m['id']][1] ?? ''); ?></p>
                    <p><strong>Part 2 Contribution:</strong> <?php echo htmlspecialchars($contributions[$m['id']][2] ?? ''); ?></p>
                    <p><strong>Quote (Vietnamese):</strong> "<?php echo htmlspecialchars($quotes[$m['id']]['vi'] ?? ''); ?>"</p>
                    <p><strong>English Translation:</strong> "<?php echo htmlspecialchars($quotes[$m['id']]['en'] ?? ''); ?>"</p>
                </dd>
                <?php endforeach; ?>
            </dl>
        </section>

        <section class="home-section">
            <h2>Group Photo</h2>
            <figure class="team-figure">
                <img class="team-photo"
                     src="images/team_photo.jpg"
                     alt="Members of Xì Mi Village Studio"
                     width="600" height="400">
                <figcaption>Photo of Xì Mi Village Studio members</figcaption>
            </figure>
        </section>

        <section class="home-section">
            <h2>Team Fun Facts</h2>

            <div class="table-wrapper">
                <table class="career-table">
                    <caption>Xì Mi Village Studio Team Fun Facts &amp; Preferences</caption>
                    <thead>
                        <tr>
                            <th scope="col">Member Name</th>
                            <th scope="col">Dream Job</th>
                            <th scope="col">Coding Snack</th>
                            <th scope="col">Hometown</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($members as $m): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($m['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($m['dream_job']); ?></td>
                            <td><?php echo htmlspecialchars($m['coding_snack']); ?></td>
                            <td><?php echo htmlspecialchars($m['hometown']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="home-section">
            <h2>Acknowledgements &amp; Ethics Statement</h2>
            <p>
                <strong>Acknowledgements:</strong>
                We would like to thank our teacher and classmates for
                their support during this project.
            </p>
            <p>
                <strong>Ethics Statement:</strong>
                We created this website honestly, following the assignment
                requirements and academic integrity standards.
            </p>
        </section>

    </main>

    <?php require __DIR__ . '/includes/footer.php'; ?>

</body>
</html>