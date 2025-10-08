# Updatable

Add a \DateTimeImmutable `updatedAt` on an entity.

## Usage

```php
// src/Entity/Sample.php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Tapomix\Doctrine\Behaviors\Contracts\UpdatableInterface;
use Tapomix\Doctrine\Behaviors\Trait\Updatable\UpdatableTrait;

#[ORM\Entity]
class Sample implements UpdatableInterface
{
    use UpdatableTrait;

    // ...
}
```

As an alternative, you can also *use* separated traits containing only properties or methods.

`use UpdatablePropertiesTrait;`  
`use UpdatableMethodsTrait;`
