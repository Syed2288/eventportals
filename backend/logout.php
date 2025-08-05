<?php
session_start();
session_destroy();
header("Location: /eventportals/frontend/index.html");
exit();
