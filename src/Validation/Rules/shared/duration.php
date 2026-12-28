<?php

declare(strict_types=1);

// An ISO 8601 duration such as "PT1H30M".
return '~^P(?!$)(\d+Y)?(\d+M)?(\d+W)?(\d+D)?(T(?=\d)(\d+H)?(\d+M)?(\d+(\.\d+)?S)?)?$~D';
