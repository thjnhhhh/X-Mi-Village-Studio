<?php
require_once __DIR__ . '/settings.php';

$currentPage = 'apply.php';

// Get the job reference from the URL
$jobReference = $_GET['job'] ?? '';

// Validate the job reference format
if (!preg_match('/^[A-Za-z0-9]{5}$/', $jobReference)) {
    $jobReference = '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Apply for a position at Xì Mi Village Studio using our online job application form.">
    <title>Xì Mi Village Studio | Apply</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to main content</a>

    <?php require __DIR__ . '/includes/header.php'; ?>

    <main id="main-content" class="content">
        <section class="home-section">
            <h2>Job Application Form</h2>
            <p>
                Complete the required fields below to apply for a position
                at Xì Mi Village Studio. Fields marked with * are required.
            </p>

            <form class="application-form"
                  method="post"
                  action="process_eoi.php"
                  novalidate>

                <div class="form-card">
                    <label for="job-reference">Job reference number *</label>
                    <input type="text"
                        id="job-reference"
                        name="job_reference"
                        value="<?= htmlspecialchars($jobReference, ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="e.g. FE001"
                        pattern="[A-Za-z0-9]{5}"
                        title="Enter exactly five letters or numbers."
                        maxlength="5"
                        required>
                </div>

                <div class="form-card">
                    <label for="first-name">First name *</label>
                    <input type="text"
                           id="first-name"
                           name="first_name"
                           placeholder="Maximum 20 characters"
                           pattern="[\p{L}\p{M} '\-]{1,20}"
                           maxlength="20"
                           autocomplete="given-name"
                           required>
                </div>

                <div class="form-card">
                    <label for="last-name">Last name *</label>
                    <input type="text"
                           id="last-name"
                           name="last_name"
                           placeholder="Maximum 20 characters"
                           pattern="[\p{L}\p{M} '\-]{1,20}"
                           maxlength="20"
                           autocomplete="family-name"
                           required>
                </div>

                <div class="form-card">
                    <label for="dob">Date of birth *</label>
                    <input type="text"
                           id="dob"
                           name="date_of_birth"
                           placeholder="dd/mm/yyyy"
                           pattern="(0[1-9]|[12][0-9]|3[01])/(0[1-9]|1[0-2])/[0-9]{4}"
                           title="Enter a date in dd/mm/yyyy format."
                           required>
                </div>

                <div class="form-card">
                    <fieldset class="choice-group">
                        <legend>Gender *</legend>

                        <div class="choice-item">
                            <input type="radio" id="gender-male"
                                   name="gender" value="Male" required>
                            <label for="gender-male">Male</label>
                        </div>

                        <div class="choice-item">
                            <input type="radio" id="gender-female"
                                   name="gender" value="Female">
                            <label for="gender-female">Female</label>
                        </div>

                        <div class="choice-item">
                            <input type="radio" id="gender-other"
                                   name="gender" value="Other">
                            <label for="gender-other">Other</label>
                        </div>

                        <div class="choice-item">
                            <input type="radio" id="gender-prefer-not"
                                   name="gender" value="Prefer not to say">
                            <label for="gender-prefer-not">Prefer not to say</label>
                        </div>
                    </fieldset>
                </div>

                <div class="form-card">
                    <label for="street-address">Street address *</label>
                    <input type="text"
                           id="street-address"
                           name="street_address"
                           maxlength="40"
                           autocomplete="street-address"
                           placeholder="Max 40 characters"
                           pattern="{1-40}"
                           required>
                </div>

                <div class="form-card">
                    <label for="suburb">Suburb/Town *</label>
                    <input type="text"
                           id="suburb"
                           name="suburb"
                           maxlength="40"
                           autocomplete="address-level2"
                           placeholder="Max 40 characters"
                           pattern="{1-40}"
                           required>
                </div>

                <div class="form-card">
                    <label for="state">State *</label>
                    <select id="state" name="state" required>
                        <option value="">Please select</option>
                        <option value="VIC">VIC</option>
                        <option value="NSW">NSW</option>
                        <option value="QLD">QLD</option>
                        <option value="NT">NT</option>
                        <option value="WA">WA</option>
                        <option value="SA">SA</option>
                        <option value="TAS">TAS</option>
                        <option value="ACT">ACT</option>
                    </select>
                </div>

                <div class="form-card">
                    <label for="postcode">Postcode *</label>
                    <input type="text"
                           id="postcode"
                           name="postcode"
                           inputmode="numeric"
                           placeholder="Exactly 4 digits"
                           pattern="[0-9]{4}"
                           maxlength="4"
                           autocomplete="postal-code"
                           required>
                </div>

                <div class="form-card">
                    <label for="email">Email *</label>
                    <input type="email"
                           id="email"
                           name="email"
                           placeholder="you@example.com"
                           maxlength="254"
                           autocomplete="email"
                           required>
                </div>

                <div class="form-card">
                    <label for="phone">Phone number *</label>
                    <input type="tel"
                           id="phone"
                           name="phone"
                           placeholder="8–12 digits"
                           pattern="[0-9]{8,12}"
                           maxlength="12"
                           inputmode="tel"
                           autocomplete="tel"
                           required>
                </div>

                <div class="form-card">
                    <fieldset class="choice-group">
                        <legend>Skills</legend>

                        <div class="choice-item">
                            <input type="checkbox" id="skill-web"
                                   name="skills[]" value="Web Design" required>
                            <label for="skill-web">Web Design</label>
                        </div>

                        <div class="choice-item">
                            <input type="checkbox" id="skill-branding"
                                   name="skills[]" value="Branding" required>
                            <label for="skill-branding">Branding</label>
                        </div>

                        <div class="choice-item">
                            <input type="checkbox" id="skill-content"
                                   name="skills[]" value="Digital Content Services" required>
                            <label for="skill-content">Digital Content Services</label>
                        </div>

                        <div class="choice-item">
                            <input type="checkbox" id="skill-frontend"
                                   name="skills[]" value="Front-End Development" required>
                            <label for="skill-frontend">Front-End Development</label>
                        </div>

                        <div class="choice-item">
                            <input type="checkbox" id="skill-design"
                                   name="skills[]" value="UI/UX Design" required>
                            <label for="skill-design">UI/UX Design</label>
                        </div>
                    </fieldset>
                </div>

                <div class="form-card">
                    <label for="other-skills">Other skills</label>
                    <textarea id="other-skills"
                              name="other_skills"
                              rows="6"
                              placeholder="Describe any additional skills & experience."></textarea>
                </div>

                <div class="form-action">
                    <button type="submit">Submit Application</button>
                    <button type="reset" class="secondary-button">Reset Form</button>
                </div>

            </form>
        </section>
    </main>

    <?php require __DIR__ . '/includes/footer.php'; ?>
</body>
</html>