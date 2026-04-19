<?php

namespace Framework\AccessControl;

use RuntimeException;

// deze exception kan worden gegooid als een gebruiker niet de juiste rechten heeft om een pagina te bekijken
class AccessDeniedException extends RuntimeException
{
}