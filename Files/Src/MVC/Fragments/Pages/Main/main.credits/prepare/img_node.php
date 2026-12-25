<?php

$imgNode = $xpath->query('.//img[@src or @data-src or @data-lazy-src or @srcset or @data-srcset]', $node)->item(0);
