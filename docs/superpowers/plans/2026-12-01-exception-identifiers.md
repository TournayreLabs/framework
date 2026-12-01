# Plan d’implémentation : identifiants des exceptions

**Objectif :** rendre les exceptions filtrables dans les logs grâce à un identifiant stable, sans modifier les signatures des factories existantes.

**Architecture :** les exceptions existantes implémentent un nouveau contrat et utilisent leur nom de classe complet comme identifiant par défaut. Une méthode fluide permet de le remplacer ; le logger ajoute cet identifiant au contexte de l’exception.

## 1. Contrat et valeur par défaut

- [ ] Ajouter `src/Contracts/Exception/IdentifiedThrowableInterface.php`, avec `identifier(): string` et `withIdentifier(string $identifier): self`.
- [ ] Faire implémenter ce contrat aux classes d’exception existantes, y compris les variantes loggables. Ne pas modifier `ThrowableInterface` ni les interfaces de factory existantes.
- [ ] Pour chaque instance créée par les API existantes, utiliser son nom de classe complet comme identifiant par défaut. Cette valeur est stable entre occurrences d’une même classe.
- [ ] Ajouter `withIdentifier()` aux traits partagés. Elle retourne une nouvelle instance de la même classe, conserve message, code, exception précédente et, pour les variantes loggables, logger et contexte. Rejeter un identifiant vide ou uniquement composé d’espaces.
- [ ] Conserver la compatibilité des constructeurs publics et des appels positionnels et nommés existants.

Exemple d’utilisation :

```php
$exception = RuntimeException::new(sprintf('Fichier "%s" introuvable.', $path))
    ->withIdentifier('file.not_found');
```

## 2. Propagation

- [ ] Modifier `src/Common/Exception/ThrowableTrait.php` et `src/Common/Exception/Loggable/LoggableThrowableTrait.php` pour que `withPrevious()` conserve l’identifiant.
- [ ] Dans chaque `fromThrowable()`, copier l’identifiant de la source si elle implémente `IdentifiedThrowableInterface`. Sinon, conserver la valeur par défaut de la classe de destination. Garder la source comme exception précédente.
- [ ] Vérifier que les deux ordres d’appel, `withIdentifier()->withPrevious()` et `withPrevious()->withIdentifier()`, préservent les mêmes données.

## 3. Logger

- [ ] Dans `src/Common/Log/DefaultLogger.php`, enrichir le contexte de `exception()` avec `error_id` lorsque l’exception reçue implémente le nouveau contrat.
- [ ] Si le contexte contient déjà `error_id`, utiliser l’identifiant porté par l’exception. Conserver les autres données du contexte, ainsi que les champs `exception` et `trace` actuels.
- [ ] Pour les exceptions qui n’implémentent pas le contrat, ne pas ajouter de champ. Ne pas changer les signatures des loggers ni le comportement de `NullLogger`.
- [ ] Documenter que cette intégration concerne les appels à `DefaultLogger::exception()` ; les appels directs à un logger PSR suivent leur propre configuration.

## 4. Vérification

- [ ] Vérifier les factories et constructeurs existants, les identifiants par défaut et explicites, le rejet des valeurs vides et la préservation des données lors des copies et conversions, pour les deux familles d’exceptions.
- [ ] Vérifier le contexte transmis au logger PSR pour une exception identifiée, une exception ordinaire et une collision sur `error_id`.
- [ ] Exécuter `make phpstan` et `make fix-check`, conformément à `AGENTS.md` ; signaler tout échec. Aucun commit sans demande explicite.
