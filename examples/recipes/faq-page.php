<?php

use ElePHPant\StructuredData\StructuredData;

$faq = StructuredData::faqPage()
    ->question('How long does delivery take?', 'Two to six business days, depending on the city.')
    ->question('Can I exchange the size?', '<p>Yes, for free, within <strong>30 days</strong>.</p>');

echo $faq;
