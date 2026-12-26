# Checklist de tests manuels multi-comptes — MA-ORIENTATION

Utilise les comptes de démonstration (mot de passe : `password`).

## Comptes de test recommandés
- Admin : admin@ma-orientation.ci
- Conseiller : conseiller@ma-orientation.ci
- Élève : eleve@ma-orientation.ci
- Parent : parent@ma-orientation.ci

## Tests à effectuer

### 1. Liaison parent–élève
- [ ] Créer un nouveau parent et demander une liaison via matricule
- [ ] Vérifier que le statut est `en_attente`
- [ ] Se connecter en admin → /admin/liaisons-parents
- [ ] Valider la liaison
- [ ] Vérifier que le parent peut maintenant voir les alertes liées
- [ ] Refuser une autre demande et vérifier l’absence d’accès

### 2. Affectation conseiller
- [ ] Admin → /admin/affectations
- [ ] Affecter le conseiller à l’élève de test
- [ ] Se connecter en conseiller → vérifier qu’il voit uniquement les expériences de cet élève
- [ ] Terminer l’affectation et vérifier que l’accès disparaît

### 3. CAP PARCOURS + points idempotents
- [ ] Élève ajoute une expérience
- [ ] Conseiller valide → points attribués
- [ ] Double-clic ou rechargement → aucun point supplémentaire
- [ ] Vérifier le journal d’audit

### 4. Protection des accès
- [ ] Élève A ne peut pas voir les données de l’élève B
- [ ] Parent non validé n’accède pas aux résultats
- [ ] Conseiller non affecté ne voit pas les expériences

### 5. Audit
- [ ] Admin → /admin/audit
- [ ] Vérifier que les actions (validation liaison, affectation, etc.) apparaissent

---

**Résultat attendu :** aucun accès non autorisé, points non doublés, historique traçable.
