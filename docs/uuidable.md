# Uuidable

Automatically generate an `uuid` for an entity.

## Usage

```php
// src/Entity/Sample.php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Tapomix\Doctrine\Behaviors\Contracts\UuidableInterface;
use Tapomix\Doctrine\Behaviors\Trait\Uuidable\UuidableTrait;

#[ORM\Entity]
class Sample implements UuidableInterface
{
    use UuidableTrait;

    // ...
}
```

As an alternative, you can also *use* separated traits containing only properties or methods.

`use UuidablePropertiesTrait;`  
`use UuidableMethodsTrait;`
