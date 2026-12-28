<?php

declare(strict_types=1);

// An ISO 8601 duration such as "PT1H30M".
// Only the last part may have a fraction.
return '~^P(?!$)(?!.*\d[.,]\d+[YMWDHS].)'
    . '(\d+([.,]\d+)?Y)?(\d+([.,]\d+)?M)?(\d+([.,]\d+)?W)?(\d+([.,]\d+)?D)?'
    . '(T(?=\d)(\d+([.,]\d+)?H)?(\d+([.,]\d+)?M)?(\d+([.,]\d+)?S)?)?$~D';
