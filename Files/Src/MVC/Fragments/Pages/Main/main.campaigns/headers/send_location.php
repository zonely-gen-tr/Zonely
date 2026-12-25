<?php

header('Location: /login?next=' . rawurlencode($next), true, 302);
