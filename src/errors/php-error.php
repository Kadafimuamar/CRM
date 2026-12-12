<?php
require_once __DIR__ . '/template.php';

$errorRootPath = isset($errorRootPath) ? $errorRootPath : standaloneRootPath();

require_once __DIR__ . '/../ChurchCRM/Utils/VersionUtils.php';

try {
    $requiredPhpVersion = \ChurchCRM\Utils\VersionUtils::getRequiredPhpVersion();
} catch (\RuntimeException $e) {
    header('Location: ' . $errorRootPath . '/errors/config-error.php?error=' . rawurlencode($e->getMessage()));
    exit;
}

http_response_code(503);
standaloneReportInstallFailure('php_unsupported');
$currentVersion = phpversion();

// Build custom sections for this error
$customSections = "### PHP Version Mismatch (HARD ERROR)\n\n";
$customSections .= "- **Current:** `" . htmlspecialchars($currentVersion) . "`\n";
$customSections .= "- **Required:** `PHP " . htmlspecialchars($requiredPhpVersion) . "`\n\n";
$customSections .= "**Severity:** Hard blocking error - Application cannot run.\n\n";
$customSections .= "Contact your hosting provider and request an immediate upgrade.";

$issueBody = buildGitHubIssueBody('PHP Version Not Supported (Hard Error)', $customSections);

$content = '<p class="text-secondary">Your web server is running an unsupported PHP version. ChurchCRM <strong>cannot run</strong> on the installed PHP version. <strong>This is a hard blocking error.</strong></p>'
    . '<div class="alert alert-danger border-2 mt-3">'
    . '<strong>Current PHP Version:</strong> <code>' . htmlspecialchars($currentVersion) . '</code><br>'
    . '<strong>Minimum Required:</strong> <code>PHP ' . htmlspecialchars($requiredPhpVersion) . ' or later</code>'
    . '</div>'
    . '<p class="text-secondary small mt-3"><strong>Contact your hosting provider immediately</strong> and request an upgrade to PHP ' . htmlspecialchars($requiredPhpVersion) . ' or later. ChurchCRM will not function until this requirement is met. If you manage your own server, upgrade PHP directly.</p>';

renderErrorPage($errorRootPath, 'PHP Version Not Supported', '❌', 'danger', $content, $issueBody);
