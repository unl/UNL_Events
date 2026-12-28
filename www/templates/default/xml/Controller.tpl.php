<?php
// A failed calendar lookup leaves an exception in place of the event listing.
// Keep the XML envelope without asking Savvy for an exception template.
$isError = $context->output instanceof \Exception;
if ($isError) {
    $code = $context->output->getCode();
    http_response_code(is_int($code) && $code >= 400 && $code <= 599 ? $code : 500);
}
echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<Events xmlns="urn:cde.berkeley.edu:babl:events:1.00" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="urn:cde.berkeley.edu:babl:events:1.00 UCBCNEvents_1.9.xsd">
<?php
if (!$isError) {
    echo $savvy->render($context->output);
}
?>
</Events>