<?php

namespace App\Actions\Data\Projects;

use App\Enums\ProjectRole;
use App\Enums\ProjectType;
use Illuminate\Support\Str;

final readonly class SelfProjects
{

    public static function get(): array
    {
        return [
            ...self::getPackages(),
            ...self::getProjects(),
        ];
    }

    private static function getPackages(): array
    {
        return [
            [
                'company' => null,
                'type' => ProjectType::PACKAGE,
                'slug' => Str::slug('Algeria Geo'),
                'name' => 'Algeria Geo',
                'header' => [
                    'en' => 'Standardized Algerian geographic dataset for Laravel applications.',
                    'fr' => 'Jeu de données géographiques algériennes standardisé pour les applications Laravel.',
                    'ar' => 'مجموعة بيانات جغرافية جزائرية موحدة لتطبيقات لارافيل.',
                ],
                'description' => [
                    'en' => 'Standardized open-source Laravel package providing normalized Algerian wilaya and commune data, eloquent relationships, and query helpers.',
                    'fr' => 'Package Laravel open-source fournissant des données structurées des wilayas et communes d’Algérie avec des helpers fluides et multilingues.',
                    'ar' => 'حزمة لارافيل مفتوحة المصدر توفر قاعدة بيانات جغرافية جزائرية موحدة للولايات والبلديات مع واجهة برمجية سريعة ودعم متعدد اللغات.',
                ],
                'link' => 'https://github.com/KaziSTM/algeria-geo',
                'main_tags' => [
                    ProjectRole::BACKEND,
                ],
                'tags' => [
                    'Laravel Package',
                    'Geolocation',
                    'Data Modeling',
                    'API',
                ],
                'details' => [
                    'en' => '# Algeria Geo — Standardizing Location Data in Laravel

Algeria Geo is a Laravel package designed to provide a **reliable, normalized, and developer-friendly geographic dataset** for Algeria, covering wilayas and communes.

In many applications, handling location data becomes error-prone due to inconsistent naming, formatting, or duplication. This package solves that by offering a **single source of truth** for Algerian geographic data.

## The Challenge

Managing geographic data in real-world applications often leads to:

- Inconsistent naming conventions (Arabic / French variations)
- Duplicate or mismatched location entries
- Lack of structured relationships between wilayas and communes
- Difficulty integrating location data across services (delivery, billing, analytics)

These issues directly impact data integrity and system reliability.

## The Approach

The package was designed with a focus on **data normalization and developer experience**.

It provides:
- A structured dataset of all Algerian wilayas and communes
- Clear relationships between entities
- A clean, expressive API for querying and retrieving location data
- Consistent formatting to eliminate ambiguity

From an architectural perspective:
- The dataset is optimized for fast lookups
- The API is designed to integrate seamlessly with Laravel applications
- The structure supports extensibility for future geographic layers or providers

## My Contribution

- Designed the full data structure and normalization strategy
- Built the package architecture and API layer
- Ensured consistency across multilingual naming formats
- Focused on developer ergonomics and ease of integration

## Outcome

The result is a lightweight and reliable package that:

- Eliminates inconsistencies in location handling
- Improves data integrity across applications
- Accelerates development of location-based features
- Provides a solid foundation for delivery, e-commerce, and SaaS systems

## Takeaways

This project highlights the importance of **data consistency as a core architectural concern**.

Even simple datasets can introduce complexity if not standardized properly. By treating data as a first-class citizen, you significantly improve system robustness and scalability.',

                    'fr' => "# Algeria Geo — Standardisation des données géographiques en Laravel

Algeria Geo est un package Laravel conçu pour fournir un **jeu de données géographiques algériennes fiable, normalisé et facile à utiliser**, couvrant les wilayas et les communes.

## Le défi

La gestion des données géographiques pose souvent plusieurs problèmes :

- Incohérences dans les noms (arabe / français)
- Données dupliquées ou incorrectes
- Relations non structurées entre wilayas et communes
- Difficulté d’intégration avec d'autres services

## L’approche

Le package propose :

- Une base de données structurée des wilayas et communes
- Des relations claires entre les entités
- Une API simple et expressive
- Un format cohérent pour éviter toute ambiguïté

## Ma contribution

- Conception du modèle de données
- Développement de l’architecture du package
- Normalisation des données multilingues
- Optimisation pour l’expérience développeur

## Résultat

Un package léger qui :

- Améliore la cohérence des données
- Simplifie le développement
- Fournit une base solide pour les systèmes basés sur la localisation

## Conclusion

Ce projet démontre que la **qualité des données est essentielle** pour construire des applications fiables et scalables.",

                    'ar' => '# Algeria Geo — توحيد البيانات الجغرافية في لارافيل

Algeria Geo هي حزمة Laravel تهدف إلى توفير **بيانات جغرافية جزائرية موحدة، دقيقة وسهلة الاستخدام** تشمل الولايات والبلديات.

## التحدي

إدارة بيانات المواقع غالبًا ما تواجه مشاكل مثل:

- اختلاف أسماء المناطق (العربية / الفرنسية)
- تكرار البيانات أو عدم دقتها
- غياب العلاقات الواضحة بين الولايات والبلديات
- صعوبة التكامل مع الأنظمة الأخرى

## الحل

توفر الحزمة:

- قاعدة بيانات منظمة للولايات والبلديات
- علاقات واضحة بين الكيانات
- واجهة برمجية بسيطة وسهلة الاستخدام
- تنسيق موحد للبيانات

## مساهمتي

- تصميم هيكلة البيانات
- تطوير بنية الحزمة وواجهة البرمجة
- توحيد البيانات متعددة اللغات
- تحسين تجربة المطور

## النتيجة

حزمة خفيفة تساعد على:

- تحسين جودة البيانات
- تسريع عملية التطوير
- بناء أنظمة تعتمد على المواقع بشكل موثوق

## الخلاصة

هذا المشروع يبرز أهمية **توحيد البيانات** كعنصر أساسي في بناء تطبيقات قوية وقابلة للتوسع.',
                ],
                'is_featured' => false,
            ],
            [
                'company' => null,
                'type' => ProjectType::PACKAGE,
                'slug' => Str::slug('Subscriptions Package'),
                'name' => 'Laravel Subscriptions',
                'header' => [
                    'en' => 'SaaS subscription plans, feature access, and usage quotas for Laravel.',
                    'fr' => 'Gestion des abonnements SaaS, des accès et des quotas d’utilisation dans Laravel.',
                    'ar' => 'إدارة اشتراكات SaaS والتحكم في الوصول إلى الميزات وحصص الاستخدام في Laravel.',
                ],
                'description' => [
                    'en' => 'An open-source Laravel package for managing the subscription lifecycle, configuring feature access by plan, and tracking usage against quotas with configurable reset periods.',
                    'fr' => 'Un package Laravel open source pour gérer le cycle de vie des abonnements, configurer l’accès aux fonctionnalités par offre et suivre la consommation de quotas qui se renouvellent à intervalles configurables.',
                    'ar' => 'حزمة Laravel مفتوحة المصدر لإدارة دورة حياة الاشتراكات، وتحديد الميزات المتاحة لكل باقة، وتتبع الاستهلاك وفق حصص تُجدّد على فترات قابلة للتخصيص.',
                ],
                'link' => 'https://github.com/KaziSTM/subscriptions',
                'main_tags' => [
                    ProjectRole::BACKEND,
                ],
                'tags' => [
                    'Laravel Package',
                    'SaaS',
                    'Subscription Management',
                    'Usage Tracking',
                ],
                'is_in_progress' => false,
                'details' => [
                    'en' => '# Laravel Subscriptions — Designing Feature Access and Usage Quotas for SaaS

Laravel Subscriptions is an open-source Laravel package for applications that need to manage recurring plans, control access to features, and track how much of each allowance a subscriber has used.

## The Challenge

A SaaS plan can include both features that are switched on or off and allowances that change over time. For example, a plan might unlock exports, allow five seats, and include 1,000 API calls per month. The application also needs to account for trials, grace periods, plan changes, cancellations, and renewals.

When those rules live across controllers and individual features, changing a plan can mean updating the same logic in several places.

## The Approach

The package separates the definition of a feature from the value assigned to it on each plan.

- A `Limitation` defines a reusable feature or quota with a stable slug and translatable metadata.
- A `Feature` links that definition to a plan and stores its value, such as enabled access or a numeric allowance.
- A `Subscription` links a subscriber to a plan and tracks its lifecycle.
- A `SubscriptionUsage` record tracks consumption for a feature and, when configured, when that usage period expires.

Laravel middleware checks active subscriptions and plan features at the route level. It can resolve the subscriber from a bound route model, the current Filament tenant, or the authenticated user. The package also provides configurable Eloquent models and an Artisan installer.

## My Contribution

I extended `laravelcm/laravel-subscriptions` with a reusable limitation model that gives feature definitions a shared identity and translatable metadata. I added plan queries for finding plans by limitation, middleware for checking subscriptions and features, and an Artisan command to simplify installation.

## Outcome

Applications can use the same feature identifier across multiple plans while assigning different values to each. A Basic plan can include 1,000 API calls per month and a Pro plan 10,000. The application can check access, record consumption, and display the remaining allowance using the same package API.

## Takeaways

Separating the feature definition, the plan allowance, and actual consumption makes subscription rules easier to change. Each can evolve independently as new plans and features are introduced.',

                    'fr' => '# Laravel Subscriptions — Gestion des fonctionnalités et des quotas pour les applications SaaS

Laravel Subscriptions est un package Laravel open source pour gérer les offres récurrentes, contrôler l’accès aux fonctionnalités et suivre la consommation des abonnés.

## Le défi

Une offre peut ouvrir l’accès aux exports, autoriser cinq utilisateurs et inclure 1 000 appels API par mois. Ces règles doivent rester cohérentes pendant les essais, les changements d’offre, les résiliations et les renouvellements.

## L’approche

- `Limitation` définit une fonctionnalité ou un quota réutilisable, avec un identifiant stable et des libellés traduisibles.
- `Feature` associe cette définition à une offre et fixe la valeur qui lui est propre.
- `Subscription` suit le cycle de vie de l’abonnement et `SubscriptionUsage` enregistre la consommation.
- Des middlewares Laravel vérifient l’abonnement actif et les fonctionnalités de l’offre au niveau des routes.

## Ma contribution

J’ai étendu `laravelcm/laravel-subscriptions` en introduisant le modèle `Limitation`, des requêtes pour retrouver les offres par fonctionnalité, des middlewares de contrôle d’accès et une commande Artisan pour faciliter l’installation.

## Résultat

Une même fonctionnalité peut être proposée dans plusieurs offres, chacune avec son propre quota. L’application peut vérifier l’accès, enregistrer la consommation et afficher le solde restant via la même API.

## Conclusion

La séparation entre la définition d’une fonctionnalité, le quota de l’offre et la consommation réelle facilite l’évolution des abonnements.',

                    'ar' => '# Laravel Subscriptions — إدارة الميزات وحصص الاستخدام في تطبيقات SaaS

Laravel Subscriptions حزمة Laravel مفتوحة المصدر لإدارة الباقات المتجددة، والتحكم في الوصول إلى الميزات، وتتبع استهلاك المشتركين.

## التحدي

قد تتيح باقة واحدة تصدير البيانات، وتسمح بإضافة خمسة مستخدمين، وتشمل ألف طلب API شهريًا. يجب أن تظل هذه القواعد متسقة خلال فترات التجربة وعند تغيير الباقات أو إلغائها أو تجديدها.

## الحل

- يعرّف `Limitation` الميزة أو الحصة بمعرّف ثابت وبيانات قابلة للترجمة.
- يربط `Feature` هذا التعريف بالباقة ويحدد القيمة الخاصة بها.
- يتابع `Subscription` دورة حياة الاشتراك، ويسجّل `SubscriptionUsage` الاستهلاك.
- تتحقق وسائط Laravel من الاشتراك النشط والميزات المتاحة على مستوى المسارات.

## مساهمتي

وسّعت حزمة `laravelcm/laravel-subscriptions` بإضافة نموذج `Limitation`، واستعلامات للعثور على الباقات بحسب الميزات، ووسائط للتحكم في الوصول، وأمر Artisan لتسهيل التثبيت.

## النتيجة

يمكن تقديم الميزة نفسها في عدة باقات بحصة مختلفة لكل منها. ويستطيع التطبيق التحقق من إمكانية الوصول، وتسجيل الاستهلاك، وعرض الحصة المتبقية عبر واجهة برمجية واحدة.

## الخلاصة

يسهّل فصل تعريف الميزة عن حصة الباقة والاستهلاك الفعلي تعديل قواعد الاشتراك وإضافة باقات وميزات جديدة.',
                ],
            ],
            [
                'company' => null,
                'type' => ProjectType::PACKAGE,
                'slug' => Str::slug('Vargo'),
                'name' => 'Vargo',
                'header' => [
                    'en' => 'Unified delivery integration platform for Algerian logistics providers.',
                    'fr' => 'Plateforme unifiée d’intégration des services de livraison en Algérie.',
                    'ar' => 'منصة موحدة لدمج خدمات التوصيل في الجزائر.',
                ],
                'description' => [
                    'en' => 'Logistics integration layer and SDK standardizing Algerian delivery carriers behind a unified, driver-based API interface.',
                    'fr' => 'Moteur d’intégration logistique et SDK unifiant les API des transporteurs algériens sous une interface basée sur des drivers.',
                    'ar' => 'منصة وSDK لدمج خدمات التوصيل في الجزائر عبر واجهة برمجية موحدة ونظام Drivers لتبسيط التتبع وإنشاء الشحنات.',
                ],
                'link' => 'https://github.com/KaziSTM/vargo',
                'main_tags' => [
                    ProjectRole::BACKEND,
                ],
                'tags' => [
                    'SDK',
                    'API',
                    'Logistics',
                    'Integration',
                    'Laravel Package',
                ],
                'is_in_progress' => false,
                'details' => [
                    'en' => '# Vargo — Engineering a Unified Delivery Integration Layer

Vargo is a platform designed to **standardize and simplify integrations with Algerian delivery providers**, offering a unified API and SDK ecosystem for developers.

Instead of handling each provider separately, Vargo abstracts their differences behind a consistent and developer-friendly interface.

## The Challenge

Delivery providers often expose:

- Inconsistent APIs and data formats
- Different authentication and request flows
- Varying capabilities and constraints
- Poor or incomplete documentation

This creates high integration overhead and tight coupling between applications and providers.

## The Approach

The platform is built around a **driver-based architecture**, where each provider is implemented as an isolated driver adhering to a shared contract.

Core design principles include:

- Unified API surface across all providers
- Normalized request and response structures
- Extensible driver system for adding new providers
- Clear separation between core logic and provider-specific implementations

An SDK layer sits on top, providing:

- Consistent developer experience
- Simplified integration workflow
- Abstraction of low-level API details
- Reusable components for rapid adoption

From an architectural perspective:

- Emphasis on **abstraction, contracts, and extensibility**
- Designed for scalability as new providers are added
- Focus on maintainability and clean API design

## My Contribution

- Designed the overall system architecture
- Implemented the driver-based integration model
- Built the unified API layer
- Developed the SDK for developer consumption
- Standardized data structures and contracts

## Outcome

Vargo enables developers to:

- Integrate multiple delivery providers through a single interface
- Reduce integration complexity and development time
- Switch or combine providers without major refactoring
- Build scalable logistics features with minimal overhead

## Takeaways

This project emphasizes the importance of **abstraction and API design**.

A well-designed integration layer can hide complexity while providing flexibility, scalability, and a significantly better developer experience.',

                    'fr' => '# Vargo — Plateforme d’intégration unifiée des services de livraison

Vargo est une plateforme permettant de **standardiser les intégrations avec les transporteurs** via une API unique.

## Le défi

- APIs hétérogènes
- Différences dans les flux d’authentification
- Complexité d’intégration

## L’approche

- Architecture basée sur des drivers
- API unifiée
- Normalisation des données
- SDK pour simplifier l’intégration

## Ma contribution

- Conception de l’architecture
- Implémentation des drivers
- Développement de l’API et du SDK

## Résultat

- Intégration simplifiée
- Réduction de la complexité
- Meilleure scalabilité

## Conclusion

Ce projet met en avant l’importance de **l’abstraction et du design d’API**.',

                    'ar' => '# Vargo — منصة موحدة لدمج خدمات التوصيل

Vargo هي منصة تهدف إلى **توحيد و تبسيط دمج خدمات التوصيل** عبر API موحدة.

## التحدي

- اختلاف APIs بين المزودين
- تعقيد التكامل
- نقص التوحيد في البيانات

## الحل

- نظام يعتمد على Drivers
- واجهة API موحدة
- توحيد البيانات
- SDK لتسهيل الاستخدام

## مساهمتي

- تصميم البنية العامة
- تطوير نظام Drivers
- بناء API و SDK

## النتيجة

- تسهيل الدمج
- تقليل التعقيد
- قابلية التوسع

## الخلاصة

هذا المشروع يبرز أهمية **تصميم APIs والطبقات الوسيطة**.',
                ],
            ],
            [
                'company' => null,
                'type' => ProjectType::PACKAGE,
                'slug' => Str::slug('Laravel Scoped Backup'),
                'name' => 'Laravel Scoped Backup',
                'header' => [
                    'en' => 'Full database backups and scoped Eloquent restores for Laravel.',
                    'fr' => 'Sauvegardes complètes et restaurations ciblées de données Eloquent pour Laravel.',
                    'ar' => 'نسخ احتياطي كامل لقواعد البيانات واستعادة انتقائية لبيانات Eloquent في لارافيل.',
                ],
                'description' => [
                    'en' => 'Open-source Laravel package for full database disaster recovery and selective backup and restore of Eloquent models and relationships, with archive verification, dry runs, and backup monitoring.',
                    'fr' => 'Package Laravel open source pour la reprise après sinistre et la sauvegarde et restauration ciblées de modèles Eloquent et de leurs relations, avec contrôle des archives, simulation et supervision.',
                    'ar' => 'حزمة لارافيل مفتوحة المصدر للتعافي من الكوارث والنسخ الاحتياطي والاستعادة الانتقائية لنماذج Eloquent وعلاقاتها، مع التحقق من سلامة الأرشيفات ومحاكاة الاستعادة ومراقبة النسخ الاحتياطية.',
                ],
                'link' => 'https://github.com/KaziSTM/laravel-scoped-backup',
                'main_tags' => [
                    ProjectRole::BACKEND,
                ],
                'tags' => [
                    'Laravel Package',
                    'Database Backup',
                    'Disaster Recovery',
                    'Eloquent',
                    'Data Portability',
                ],
                'is_in_progress' => false,
                'is_featured' => false,
                'details' => [
                    'en' => <<<'MARKDOWN'
# Laravel Scoped Backup — Database Backup and Selective Recovery

Laravel Scoped Backup is an open-source package that combines **full database backups** with **selective Eloquent backup and restore**.

## The Challenge

A full database dump is useful for disaster recovery. In a shared SaaS database, a recovery request may concern just one tenant, workspace, or company and its related records. Selected data may also need to move from production to a staging or development environment.

## The Approach

- **Full database backups** use native tools or backup APIs for PostgreSQL, MySQL, MariaDB, and SQLite.
- **Scoped backups** stream selected Eloquent models and declared relationships into portable JSON Lines archives. Restores can match records using natural keys, such as a company slug, and insert or update them in chunks.
- **Restore validation** uses SHA-256 checksums to verify archives. A scoped restore can run in dry-run mode to validate the dataset and record matching without writing to the database.
- **Retention and monitoring** prune expired archives while preserving their audit records. An Artisan health check can flag stale backups, archive corruption, and unexpected drops in backup size.

## My Contribution

I designed and implemented the two backup workflows, the scoped export and restore pipeline, and the archive verification, retention, and health checks. I exposed the workflows through Artisan commands and Laravel action classes.

## Outcome

A Laravel team can keep full backups for disaster recovery while exporting or restoring a specific dataset when only one part of the application needs attention.
MARKDOWN,
                    'fr' => <<<'MARKDOWN'
# Laravel Scoped Backup — Sauvegarde et restauration ciblée

Laravel Scoped Backup est un package open source qui combine **la sauvegarde complète des bases de données** et **la sauvegarde et la restauration ciblées de données Eloquent**.

## Le défi

Une sauvegarde complète sert à la reprise après sinistre. Dans une base SaaS partagée, une demande de restauration peut concerner uniquement un client, un espace de travail ou une entreprise et ses données associées. Il peut aussi être nécessaire de transférer un sous-ensemble de données de la production vers la préproduction ou le développement.

## L’approche

- **Sauvegarde complète** avec les outils ou API natifs de PostgreSQL, MySQL, MariaDB et SQLite.
- **Sauvegarde ciblée** des modèles Eloquent sélectionnés et de leurs relations déclarées, exportés en flux au format JSON Lines. La restauration peut retrouver les enregistrements par clé naturelle, comme le slug d’une entreprise, puis les insérer ou les mettre à jour par lots.
- **Validation de la restauration** avec contrôle d’intégrité SHA-256 et simulation d’une restauration ciblée sans écriture en base.
- **Rétention et supervision** avec suppression des archives expirées, conservation des traces d’audit et détection des sauvegardes trop anciennes, des archives corrompues et des baisses inhabituelles de taille.

## Ma contribution

J’ai conçu et développé les deux modes de sauvegarde, le processus d’export et de restauration ciblés, ainsi que les contrôles d’intégrité, de rétention et de supervision. Ces fonctionnalités sont accessibles via des commandes Artisan et des classes d’action Laravel.

## Résultat

Une équipe Laravel peut conserver des sauvegardes complètes pour la reprise après sinistre et exporter ou restaurer un jeu de données précis selon ses besoins.
MARKDOWN,
                    'ar' => <<<'MARKDOWN'
# Laravel Scoped Backup — النسخ الاحتياطي والاستعادة الانتقائية

Laravel Scoped Backup حزمة مفتوحة المصدر تجمع بين **النسخ الاحتياطي الكامل لقواعد البيانات** و**النسخ الاحتياطي والاستعادة الانتقائية لبيانات Eloquent**.

## التحدي

تُستخدم النسخة الكاملة من قاعدة البيانات للتعافي من الكوارث. لكن في تطبيقات SaaS التي تشترك فيها عدة جهات في قاعدة بيانات واحدة، قد يقتصر طلب الاستعادة على بيانات عميل أو مساحة عمل أو شركة واحدة والسجلات المرتبطة بها. وقد يحتاج الفريق أيضًا إلى نقل مجموعة محددة من بيانات الإنتاج إلى بيئة الاختبار أو التطوير.

## الحل

- **نسخ احتياطي كامل** باستخدام أدوات أو واجهات النسخ الأصلية في PostgreSQL وMySQL وMariaDB وSQLite.
- **نسخ احتياطي انتقائي** يصدّر نماذج Eloquent المحددة وعلاقاتها المعرّفة تدريجيًا بصيغة JSON Lines. ويمكن عند الاستعادة مطابقة السجلات بمفاتيح طبيعية، مثل المعرّف النصي للشركة، ثم إدراجها أو تحديثها على دفعات.
- **التحقق قبل الاستعادة** باستخدام بصمات SHA-256 لفحص سلامة الأرشيفات، مع إمكانية محاكاة الاستعادة الانتقائية دون الكتابة إلى قاعدة البيانات.
- **سياسات الاحتفاظ والمراقبة** لحذف الأرشيفات منتهية الصلاحية مع حفظ سجلات التدقيق، ورصد النسخ القديمة أو التالفة والانخفاض غير المعتاد في حجمها.

## مساهمتي

صممت وطوّرت مساري النسخ الاحتياطي وآلية التصدير والاستعادة الانتقائية، إلى جانب وظائف التحقق من سلامة الأرشيفات وسياسات الاحتفاظ والمراقبة. وأتحت هذه الوظائف عبر أوامر Artisan وفئات الإجراءات في Laravel.

## النتيجة

يمكن لفريق يعمل بلارافيل الاحتفاظ بنسخ كاملة للتعافي من الكوارث، وتصدير أو استعادة مجموعة محددة من البيانات عند الحاجة.
MARKDOWN,
                ],
            ],
        ];
    }

    private static function getProjects(): array
    {
        return [
            [
                'company' => null,
                'slug' => Str::slug('Halal Audit'),
                'type' => ProjectType::PROJECT,
                'name' => 'Halal Audit',
                'header' => [
                    'en' => 'Modern landing page for halal certification and audit services.',
                    'fr' => 'Landing page moderne pour les services de certification et d’audit halal.',
                    'ar' => 'صفحة هبوط حديثة لخدمات التدقيق والشهادات الحلال.',
                ],
                'description' => [
                    'en' => 'Corporate platform designed for international halal certification and audit services, focused on content hierarchy, trust, and conversion.',
                    'fr' => 'Plateforme corporate axée sur la certification et l’audit halal international, optimisée pour la clarté, la confiance et la conversion.',
                    'ar' => 'منصة تعريفية واحترافية لعرض خدمات التدقيق والشهادات الحلال الدولية مع تركيز عالي على الوضوح وبناء الثقة وتحقيق التحويل.',
                ],
                'link' => 'https://halal-audit.com/en/',
                'main_tags' => [
                    ProjectRole::FULLSTACK,
                ],
                'tags' => [
                    'Landing Page',
                    'Corporate Website',
                    'UI/UX',
                    'TALL Stack',
                    'SEO',
                    'Performance',
                ],
                'start' => '2022-06-01',
                'end' => '2022-07-01',
                'details' => [
                    'en' => '# Halal Audit — Engineering a High-Conversion Corporate Landing Page

Halal Audit is a corporate website designed to **present certification and audit services with clarity, credibility, and conversion in mind**, targeting businesses operating under international halal standards.

The project focused on transforming a complex, regulatory-driven service into a **clear and persuasive digital experience**.

## The Challenge

The primary challenge was not technical complexity, but **communication and trust-building**:

- Translating technical audit processes into accessible content
- Establishing credibility for a regulatory service
- Structuring information for both readability and conversion
- Supporting an international, multilingual audience

This required aligning **design, content, and performance** into a cohesive experience.

## The Approach

The platform was designed as a **conversion-oriented landing page**, with a strong emphasis on content hierarchy and user flow.

Key decisions included:

- Structuring content to progressively explain the concept of halal auditing
- Highlighting value propositions and trust signals (credibility, expertise)
- Designing clear call-to-action paths to guide user interaction
- Optimizing layout for readability across devices

From a technical perspective:

- Built using the **TALL stack** for maintainability and flexibility
- Focused on performance optimization (fast load times, lightweight assets)
- Implemented SEO-friendly structure (semantic HTML, metadata, content clarity)
- Ensured responsiveness across all screen sizes

## My Contribution

- Developed the full backend and frontend architecture
- Built reusable UI components using TALL stack
- Structured content flow for improved UX and conversion
- Optimized performance and responsiveness
- Implemented SEO best practices

## Outcome

The result is a professional and effective landing page that:

- Clearly communicates a complex regulatory service
- Builds trust through structured content and design
- Guides users toward conversion with minimal friction
- Performs efficiently across devices and networks

## Takeaways

This project demonstrates that simplicity requires precision.

High-performing landing pages rely on **clear messaging, structured content, and optimized performance** — not just visual design.',

                    'fr' => '# Halal Audit — Conception d’une landing page corporate à forte conversion

Halal Audit est un site conçu pour **présenter des services d’audit et de certification halal** de manière claire et professionnelle.

## Le défi

- Simplifier un contenu technique et réglementaire
- Construire la confiance auprès des entreprises
- Structurer le contenu pour la conversion
- Adapter le site à une audience internationale

## L’approche

- Design orienté conversion
- Hiérarchisation claire du contenu
- Mise en avant des propositions de valeur
- Optimisation SEO et performance

## Ma contribution

- Développement backend et frontend
- Création des composants UI
- Structuration UX du contenu
- Optimisation des performances

## Résultat

Une plateforme qui :

- Clarifie les services proposés
- Renforce la crédibilité
- Améliore la conversion

## Conclusion

Ce projet montre que **la clarté et la structure** sont essentielles pour des produits simples mais efficaces.',

                    'ar' => '# Halal Audit — تصميم صفحة هبوط عالية التحويل

Halal Audit هو موقع تعريفي تم تطويره لعرض **خدمات التدقيق والشهادات الحلال** بطريقة واضحة واحترافية.

## التحدي

- تبسيط محتوى تقني ومعقد
- بناء الثقة مع الشركات
- تنظيم المحتوى لتحقيق التحويل
- استهداف جمهور دولي

## الحل

- تصميم يركز على التحويل
- تنظيم واضح للمحتوى
- إبراز القيمة والخدمات
- تحسين الأداء و SEO

## مساهمتي

- تطوير الواجهة والخلفية
- بناء مكونات UI
- تحسين تجربة المستخدم
- تحسين الأداء

## النتيجة

موقع يحقق:

- وضوح في عرض الخدمات
- بناء الثقة
- تحسين معدل التحويل

## الخلاصة

هذا المشروع يوضح أن **الوضوح والتنظيم** هما الأساس في نجاح صفحات الهبوط.',
                ],
            ],
            [
                'company' => null,
                'slug' => Str::slug('TradeConnect'),
                'type' => ProjectType::PROJECT,
                'name' => 'TradeConnect',
                'header' => [
                    'en' => 'Multi-tenant B2B trade marketing and field operations platform.',
                    'fr' => 'Plateforme B2B multi-tenant de trade marketing et de gestion des opérations terrain.',
                    'ar' => 'منصة B2B متعددة المستأجرين لإدارة التسويق التجاري والعمليات الميدانية.',
                ],
                'description' => [
                    'en' => 'Enterprise B2B platform designed for FMCG companies and their subsidiaries to manage trade marketing operations, field teams, product catalogues, inventory, geographic zones, and execution reporting from a centralized system.',
                    'fr' => 'Plateforme B2B destinée aux entreprises FMCG et à leurs filiales pour gérer les opérations de trade marketing, les équipes terrain, les catalogues produits, les stocks, les zones géographiques et le reporting depuis une plateforme centralisée.',
                    'ar' => 'منصة B2B موجهة لشركات السلع الاستهلاكية سريعة التداول وفروعها لإدارة عمليات التسويق التجاري والفرق الميدانية وكتالوجات المنتجات والمخزون والمناطق الجغرافية والتقارير من خلال نظام مركزي.',
                ],
                'link' => null,
                'main_tags' => [
                    ProjectRole::BACKEND,
                    ProjectRole::FULLSTACK,
                ],
                'is_featured' => true,
                'is_in_progress' => true,
                'tags' => [
                    'B2B',
                    'SaaS',
                    'Multi-Tenancy',
                    'Trade Marketing',
                    'Laravel',
                    'Filament',
                    'API',
                    'Inventory',
                ],
                'start' => '2025-04-12',
                'end' => null,
                'details' => [
                    'en' => '# TradeConnect — Engineering a Multi-Tenant B2B Trade Marketing Platform

TradeConnect is a **multi-tenant B2B platform designed for FMCG companies and their subsidiaries** to manage, monitor, and optimize trade marketing activities and field operations from a centralized system.

The platform combines organizational management, field execution, product catalogue management, inventory tracking, geographic intelligence, and reporting into a single enterprise application.

## The Challenge

Trade marketing operations involve multiple organizational entities, field teams, retail clients, products, warehouses, and geographic territories.

The platform needed to provide:

- Secure multi-tenant isolation
- Hierarchical user roles and permissions
- Management of organizational divisions
- Geographic territory and zone management
- Retail client and outlet management
- Field task assignment and execution
- Reusable operational instructions
- Product catalogue and variant management
- Multi-location inventory tracking
- Field reports and photo evidence
- Complete status history and auditability
- A centralized REST API for external clients

The system also needed to support multiple languages and maintain a consistent data model across all tenants.

## The Approach

The platform was designed using a **domain-driven and modular architecture**, separating the application into dedicated business domains.

The main domains include:

- **Core** — authentication, authorization, tenants, and settings
- **Organization** — divisions, geographic zones, and clients
- **Tasks** — field tasks, instructions, and status histories
- **Products** — brands, categories, products, and variants
- **Stock** — warehouses, stock levels, and stock movements

Each module maintains its own models, migrations, API controllers, resources, routes, and domain-specific authorization logic.

## Multi-Tenancy

A major part of the platform is its multi-tenant architecture.

Tenant context is resolved through middleware and used to isolate application data. Users belong to tenants, while roles and permissions are managed within the tenant context.

The architecture supports tenant-specific database connections and configurable tenant isolation strategies.

## Organization & Geographic Management

The organization domain allows companies to model their operational structure using hierarchical divisions.

Divisions support:

- Parent/child relationships
- User assignments
- Zone assignments
- Hierarchical navigation

Geographic zones use spatial data and support:

- Hierarchical zones
- Polygon-based territories
- WGS84 coordinates
- Spatial containment queries
- Bounding-box queries
- Distance calculations
- Geographic filtering

Clients can be associated with zones and divisions and can be located using latitude and longitude coordinates.

## Field Task Management

The task domain provides the operational layer for field teams.

The platform supports:

- Creating and assigning field tasks
- Assigning tasks to merchandisers
- Assigning trade supervisors
- Associating tasks with zones and clients
- Reusable operational instructions
- Task priorities
- Distance-based task ordering
- Task notes
- Execution reports
- Photo evidence
- Supervisor review workflows

Tasks can be associated with both geographic zones and individual clients, while instructions can be reused across multiple tasks.

## Status & Audit Management

One of the key architectural features is the centralized **polymorphic status history system**.

Instead of overwriting an entity\'s status, every status transition is stored in `status_histories`.

Each transition records:

- Current status
- Previous status
- User who made the change
- Timestamp
- Reason for the change
- Entity being modified

The latest status is exposed through a virtual model accessor while the complete history remains available for auditing, compliance, and reporting.

This same mechanism can be shared by different entities such as tasks and instructions through polymorphic relationships.

## Product Catalogue

The catalogue domain provides centralized product management for trade marketing operations.

It supports:

- Brand management
- Hierarchical categories
- Products
- Product variants
- SKU management
- Product/category relationships
- Brand/category relationships
- Product assignments to divisions
- Variant pricing

The catalogue is separated from inventory so that products and their variants can be managed independently from their physical stock.

## Inventory Management

The inventory domain manages stock across multiple warehouses and locations.

The system supports:

- Warehouse management
- Warehouse managers
- Stock levels
- Variant-level inventory
- Stock movement history
- Inbound and outbound movements
- Movement reasons
- Real-time stock quantities
- Inventory tracking across locations

Stock movements provide a historical record while `StockLevel` represents the current inventory state.

## Field Execution & Reporting

Field teams can execute assigned tasks and provide evidence of their work.

The reporting layer supports:

- Task execution reports
- Photo evidence
- POS material information
- Shelf photos
- Pricing information
- Stock information
- Compliance monitoring
- Supervisor review and approval

This allows field execution to be connected directly to the operational and commercial data managed by the platform.

## Authentication & Authorization

The platform exposes a REST API secured using **Laravel Sanctum**.

The authorization model combines:

- Authentication tokens
- Role-Based Access Control
- Granular permissions
- Policy-based authorization
- Tenant-level isolation

The documented role hierarchy includes Super Admin, Admin, Manager, and Staff, with permissions controlling operations such as viewing, creating, updating, and deleting resources.

## API Architecture

The system follows a RESTful API architecture with versioned endpoints.

API requests follow a layered flow:

1. Authentication
2. Tenant context resolution
3. Authorization
4. Controller
5. Service/domain logic
6. Eloquent models
7. API resources
8. JSON serialization
9. Pagination and metadata

The API supports resource collections, individual resources, related resources, pagination, and standardized response structures.

Examples include task resources and related endpoints for notes, status histories, and reports.

## Multi-Language Support

The platform supports:

- English
- French
- Arabic
- User-specific language preferences
- UTF-8 content
- Right-to-left interfaces

Translatable domain content is handled using dedicated translation support.

## Technical Architecture

The platform was built around a modern Laravel stack:

- **Laravel 13**
- **PHP 8.4+**
- **Filament 5**
- **TALL Stack**
- **MySQL / MariaDB**
- **Livewire 4**
- **Alpine.js**
- **Tailwind CSS v4**
- **Vite 7**

Key packages include Spatie Permission, Spatie Translatable, Spatie Media Library, Laravel Enum, and an adjacency-list package for hierarchical data.

## Architecture & Engineering Principles

The system follows several architectural patterns:

- Domain-Driven Design
- Modular architecture
- Service layer pattern
- Repository-style Eloquent usage
- Polymorphic relationships
- Observer/event-based behavior
- Trait-based reusable functionality
- Virtual model accessors
- Policy-based authorization
- SOLID principles

The modular structure keeps Organization, Tasks, Products, and Stock domains independently maintainable while allowing them to interact through defined relationships.

## Performance & Data Integrity

The platform uses several database and application-level optimizations:

- Foreign-key indexes
- Compound indexes
- Spatial indexes
- Eager loading
- Pagination
- Redis caching
- Tenant-aware cache keys
- Query result caching
- Database transactions
- Soft deletes

The database follows a normalized 3NF structure with explicit foreign keys and strategic indexing.

## Security

Security was implemented across several layers:

- Sanctum token authentication
- RBAC
- Granular permissions
- Policy authorization
- Tenant isolation
- Password hashing
- CSRF protection
- API rate limiting
- Audit trails
- Soft deletion
- Configurable tenant-specific encryption
- Optional separate databases per tenant

Tenant context is validated during requests so users cannot access data belonging to another tenant.

## My Contribution

- Designed and implemented the backend architecture
- Built the multi-tenant infrastructure
- Developed the core business logic
- Designed the modular domain architecture
- Implemented authentication and authorization
- Developed the Organization domain
- Built the field task and instruction management system
- Implemented the polymorphic status history architecture
- Developed the product catalogue
- Implemented inventory and stock movement management
- Built RESTful APIs and API resources
- Implemented geographic and spatial functionality
- Developed administrative interfaces with Filament
- Implemented multilingual functionality
- Worked on data integrity, authorization, and performance optimization

## Outcome

TradeConnect provides FMCG organizations with a centralized operational platform capable of connecting:

**Organization → Geography → Clients → Field Teams → Tasks → Products → Inventory → Reports**

The result is a scalable system that gives companies greater visibility over field execution while maintaining strict tenant isolation and detailed operational auditability.

## Takeaways

TradeConnect was a technically demanding enterprise application because it combined several complex domains into a single platform.

The project provided extensive experience with **multi-tenancy, modular architecture, RBAC, spatial data, field operations, inventory management, REST APIs, polymorphic audit trails, and enterprise-grade Laravel architecture**.',

                    'fr' => '# TradeConnect — Conception d’une plateforme B2B multi-tenant de trade marketing

TradeConnect est une **plateforme B2B multi-tenant destinée aux entreprises FMCG et à leurs filiales** pour gérer, suivre et optimiser les opérations de trade marketing et les activités terrain depuis un système centralisé.

La plateforme regroupe la gestion organisationnelle, les opérations terrain, le catalogue produits, les stocks, les données géographiques et le reporting au sein d’une même application.

## Le défi

Les opérations de trade marketing impliquent plusieurs entités organisationnelles, équipes terrain, points de vente, produits, entrepôts et territoires géographiques.

La plateforme devait notamment gérer :

- L’isolation multi-tenant
- Les rôles et permissions hiérarchiques
- Les divisions organisationnelles
- Les zones géographiques
- Les clients et points de vente
- Les tâches terrain
- Les instructions opérationnelles réutilisables
- Les catalogues et variantes produits
- Les stocks multi-emplacements
- Les rapports terrain et preuves photographiques
- L’historique complet des statuts
- Une API REST centralisée

## L’approche

L’application repose sur une **architecture modulaire inspirée du Domain-Driven Design**.

Les principaux domaines sont :

- **Core** — authentification, autorisation, tenants et paramètres
- **Organization** — divisions, zones et clients
- **Tasks** — tâches, instructions et historiques de statuts
- **Products** — marques, catégories, produits et variantes
- **Stock** — entrepôts, niveaux de stock et mouvements

Chaque module possède ses propres modèles, migrations, routes API, ressources et mécanismes d’autorisation.

## Multi-tenancy

La plateforme utilise une architecture multi-tenant permettant d’isoler les données et la configuration de chaque organisation.

Le contexte du tenant est résolu par middleware et utilisé pour filtrer les accès aux données. L’architecture prend également en charge les connexions de base de données spécifiques aux tenants.

## Organisation & géographie

Le domaine Organization permet de représenter la structure opérationnelle des entreprises à travers des divisions hiérarchiques.

Il comprend :

- Divisions parent/enfant
- Affectation des utilisateurs
- Affectation aux zones
- Zones géographiques hiérarchiques
- Polygones géographiques
- Coordonnées WGS84
- Requêtes spatiales
- Calculs de distance
- Gestion des clients et points de vente

Les zones peuvent être utilisées pour filtrer et organiser les opérations terrain.

## Gestion des tâches terrain

Le module Tasks permet de gérer l’exécution des opérations terrain.

Il prend en charge :

- Création et affectation des tâches
- Affectation aux merchandisers
- Affectation aux superviseurs
- Association aux zones et clients
- Instructions réutilisables
- Priorités
- Tri selon la distance
- Notes
- Rapports
- Preuves photographiques
- Validation par les superviseurs

## Gestion des statuts & audit

Une architecture de **Status History polymorphe** permet de conserver chaque changement de statut au lieu de l’écraser.

Chaque changement conserve :

- Le statut actuel
- Le statut précédent
- L’utilisateur responsable
- La date
- La raison du changement
- L’entité concernée

Cela fournit un historique complet et immuable exploitable pour l’audit, la conformité et le reporting.

## Catalogue produits

Le catalogue permet de gérer :

- Les marques
- Les catégories hiérarchiques
- Les produits
- Les variantes
- Les SKU
- Les relations produits/catégories
- Les relations marques/catégories
- L’affectation des produits aux divisions
- Les prix des variantes

## Gestion des stocks

Le module Stock permet de gérer les stocks sur plusieurs entrepôts.

Il comprend :

- Gestion des entrepôts
- Gestion des responsables
- Niveaux de stock
- Stock par variante
- Mouvements de stock
- Entrées et sorties
- Historique des mouvements
- Motifs des mouvements
- Suivi des quantités

## Reporting terrain

Les équipes terrain peuvent documenter l’exécution de leurs tâches grâce à :

- Rapports d’exécution
- Preuves photographiques
- Informations sur les supports POS
- Photos des rayons
- Informations de prix
- Données de stock
- Suivi de conformité
- Validation par les superviseurs

## API & sécurité

L’application expose une API REST sécurisée avec **Laravel Sanctum**.

Elle combine :

- Authentification par token
- RBAC
- Permissions granulaires
- Policies
- Isolation tenant
- Validation des accès

## Architecture technique

- **Laravel 13**
- **PHP 8.4+**
- **Filament 5**
- **TALL Stack**
- **MySQL / MariaDB**
- **Livewire 4**
- **Alpine.js**
- **Tailwind CSS v4**
- **Vite 7**

## Ma contribution

- Conception et développement de l’architecture backend
- Mise en place de la multi-tenancy
- Développement de la logique métier
- Conception de l’architecture modulaire
- Authentification et autorisation
- Développement du domaine Organization
- Développement du système de tâches terrain
- Mise en place de l’historique polymorphe des statuts
- Développement du catalogue produits
- Gestion des stocks
- Développement des APIs REST
- Fonctionnalités géographiques et spatiales
- Interfaces d’administration avec Filament
- Support multilingue
- Optimisation des performances et de l’intégrité des données

## Résultat

TradeConnect permet de connecter au sein d’un même système :

**Organisation → Géographie → Clients → Équipes terrain → Tâches → Produits → Stocks → Rapports**

La plateforme fournit ainsi une visibilité centralisée sur les opérations terrain tout en garantissant l’isolation des tenants et une traçabilité complète des opérations.

## Conclusion

TradeConnect a constitué un projet particulièrement riche techniquement en combinant **multi-tenancy, architecture modulaire, RBAC, données spatiales, opérations terrain, gestion des stocks, APIs REST et audit polymorphe** dans une architecture Laravel d’entreprise.',

                    'ar' => '# TradeConnect — بناء منصة B2B متعددة المستأجرين لإدارة التسويق التجاري

TradeConnect هي **منصة B2B متعددة المستأجرين موجهة لشركات السلع الاستهلاكية سريعة التداول وفروعها** لإدارة ومتابعة وتحسين عمليات التسويق التجاري والعمليات الميدانية من خلال نظام مركزي.

تجمع المنصة بين إدارة الهيكل التنظيمي والعمليات الميدانية وكتالوج المنتجات والمخزون والمعلومات الجغرافية والتقارير في تطبيق مؤسسي واحد.

## التحدي

تتضمن عمليات التسويق التجاري عدة كيانات تنظيمية وفرق ميدانية ونقاط بيع ومنتجات ومستودعات ومناطق جغرافية.

كان النظام بحاجة إلى دعم:

- عزل بيانات المستأجرين
- الأدوار والصلاحيات الهرمية
- إدارة الأقسام التنظيمية
- إدارة المناطق الجغرافية
- إدارة العملاء ونقاط البيع
- إدارة المهام الميدانية
- التعليمات التشغيلية القابلة لإعادة الاستخدام
- كتالوج المنتجات والمتغيرات
- إدارة المخزون في عدة مواقع
- تقارير العمليات الميدانية والأدلة المصورة
- سجل كامل لتغييرات الحالات
- REST API مركزية

## الحل

تم تصميم المنصة باستخدام **بنية معيارية مستوحاة من Domain-Driven Design**.

تشمل المجالات الرئيسية:

- **Core** — المصادقة والصلاحيات والمستأجرون والإعدادات
- **Organization** — الأقسام والمناطق والعملاء
- **Tasks** — المهام والتعليمات وسجل الحالات
- **Products** — العلامات التجارية والفئات والمنتجات والمتغيرات
- **Stock** — المستودعات ومستويات المخزون وحركاته

كل وحدة مستقلة وتحتوي على نماذجها وعمليات الترحيل ومسارات API وموارد API وآليات الصلاحيات الخاصة بها.

## تعدد المستأجرين

تعتمد المنصة على بنية Multi-Tenant تسمح بعزل بيانات وإعدادات كل مؤسسة.

يتم تحديد سياق المستأجر من خلال Middleware، ثم استخدامه لعزل البيانات والطلبات. كما تدعم البنية اتصالات قواعد بيانات مخصصة لكل مستأجر.

## الهيكل التنظيمي والموقع الجغرافي

يسمح نطاق Organization بتمثيل الهيكل التشغيلي للشركات من خلال أقسام هرمية.

تشمل الوظائف:

- أقسام مترابطة بنظام أب/أبناء
- ربط المستخدمين بالأقسام
- ربط الأقسام بالمناطق
- مناطق جغرافية هرمية
- مضلعات جغرافية
- إحداثيات WGS84
- استعلامات مكانية
- حساب المسافات
- إدارة العملاء ونقاط البيع

يمكن استخدام المناطق الجغرافية لتنظيم وتصفية العمليات الميدانية.

## إدارة المهام الميدانية

يوفر نظام Tasks طبقة كاملة لإدارة العمليات الميدانية.

يدعم:

- إنشاء وإسناد المهام
- إسناد المهام إلى فرق الـ Merchandisers
- إسناد المشرفين
- ربط المهام بالمناطق والعملاء
- التعليمات التشغيلية القابلة لإعادة الاستخدام
- الأولويات
- ترتيب المهام حسب المسافة
- الملاحظات
- التقارير
- الأدلة المصورة
- مراجعة واعتماد المشرفين

## إدارة الحالات والتدقيق

تم بناء نظام **Polymorphic Status History** بحيث يتم الاحتفاظ بكل تغيير في الحالة بدلًا من استبداله.

يتم تسجيل:

- الحالة الحالية
- الحالة السابقة
- المستخدم الذي قام بالتغيير
- وقت التغيير
- سبب التغيير
- الكيان المتأثر

يوفر ذلك سجلًا كاملًا وغير قابل للتعديل يمكن استخدامه للتدقيق والامتثال والتقارير.

## كتالوج المنتجات

يدعم النظام:

- إدارة العلامات التجارية
- الفئات الهرمية
- المنتجات
- المتغيرات
- SKU
- العلاقات بين المنتجات والفئات
- العلاقات بين العلامات التجارية والفئات
- ربط المنتجات بالأقسام
- أسعار المتغيرات

## إدارة المخزون

يسمح نظام Stock بإدارة المخزون عبر عدة مستودعات.

يشمل:

- إدارة المستودعات
- إدارة المسؤولين عن المستودعات
- مستويات المخزون
- المخزون حسب المتغير
- حركات المخزون
- عمليات الدخول والخروج
- سجل حركات المخزون
- أسباب الحركات
- متابعة الكميات

## التقارير والعمليات الميدانية

يمكن للفرق الميدانية توثيق تنفيذ المهام من خلال:

- تقارير التنفيذ
- الأدلة المصورة
- معلومات مواد نقاط البيع
- صور الرفوف
- معلومات الأسعار
- بيانات المخزون
- متابعة الالتزام
- مراجعة واعتماد المشرفين

## API والأمان

توفر المنصة REST API مؤمنة باستخدام **Laravel Sanctum**.

وتعتمد على:

- المصادقة باستخدام Tokens
- RBAC
- صلاحيات دقيقة
- Policies
- عزل المستأجرين
- التحقق من الصلاحيات

## البنية التقنية

- **Laravel 13**
- **PHP 8.4+**
- **Filament 5**
- **TALL Stack**
- **MySQL / MariaDB**
- **Livewire 4**
- **Alpine.js**
- **Tailwind CSS v4**
- **Vite 7**

## مساهمتي

- تصميم وتطوير البنية الخلفية
- بناء نظام Multi-Tenancy
- تطوير منطق الأعمال
- تصميم البنية المعيارية
- تطوير المصادقة والصلاحيات
- تطوير نطاق Organization
- تطوير نظام المهام الميدانية
- بناء نظام سجل الحالات متعدد الأشكال
- تطوير كتالوج المنتجات
- تطوير نظام المخزون
- بناء REST APIs
- تطوير الوظائف الجغرافية والمكانية
- تطوير واجهات الإدارة باستخدام Filament
- دعم تعدد اللغات
- تحسين الأداء وسلامة البيانات

## النتيجة

تربط TradeConnect عدة جوانب تشغيلية في نظام واحد:

**الهيكل التنظيمي → المناطق الجغرافية → العملاء → الفرق الميدانية → المهام → المنتجات → المخزون → التقارير**

توفر المنصة بذلك رؤية مركزية للعمليات الميدانية مع الحفاظ على عزل المستأجرين وتوفير سجل كامل للعمليات والتغييرات.

## الخلاصة

كان TradeConnect مشروعًا مؤسسيًا غنيًا من الناحية التقنية، حيث جمع بين **Multi-Tenancy وModular Architecture وRBAC والبيانات المكانية والعمليات الميدانية وإدارة المخزون وREST APIs وسجلات التدقيق متعددة الأشكال** ضمن بنية Laravel قابلة للتوسع.',
                ],
            ],
            [
                'company' => null,
                'slug' => Str::slug('rentAGame'),
                'type' => ProjectType::PROJECT,
                'name' => 'rentAGame',
                'header' => [
                    'en' => 'Peer-to-peer physical video game rental marketplace and booking platform.',
                    'fr' => 'Marketplace de location de jeux vidéo physiques entre particuliers et plateforme de réservation.',
                    'ar' => 'منصة وسوق إلكتروني لتأجير ألعاب الفيديو الفعلية بين الأفراد وحجزها بأمان.',
                ],
                'description' => [
                    'en' => 'Community-driven peer-to-peer marketplace connecting gamers to rent, list, and exchange physical video games with secure deposits, Stripe payments, integrated messaging, and dispute management.',
                    'fr' => 'Plateforme communautaire de location de jeux vidéo physiques entre particuliers, intégrant la réservation sécurisée, les dépôts de garantie Stripe, la messagerie en temps réel et la gestion des litiges.',
                    'ar' => 'منصة مجتمعية لتأجير ألعاب الفيديو المادية بين المستخدمين، تتيح نشر الإعلانات، الحجز الآمن، حجز مبالغ التأمين عبر Stripe، المراسلة الفورية، وإدارة النزاعات.',
                ],
                'link' => 'https://github.com/KaziSTM/rentAgame',
                'main_tags' => [
                    ProjectRole::FULLSTACK,
                ],
                'is_featured' => true,
                'is_in_progress' => true,
                'tags' => [
                    'P2P Marketplace',
                    'TALL Stack',
                    'Livewire',
                    'Filament',
                    'Stripe Payments',
                    'Dispute Management',
                    'Real-Time Chat',
                ],
                'start' => '2026-07-01',
                'end' => '2026-11-10',
                'details' => [
                    'en' => '# rentAGame — Building a Secure Peer-to-Peer Video Game Rental Marketplace
rentAGame is a **peer-to-peer marketplace designed to connect gamers and game owners**, allowing users to list, discover, and rent physical video games through a trusted and fully managed rental workflow.
The project addresses the high cost of purchasing physical console games and the underutilization of personal libraries by turning them into an accessible, circular gaming economy.
## The Challenge
Building a reliable C2C physical rental marketplace introduces unique trust, logistical, and transaction risks:
- **Security & Asset Protection**: Protecting owners from game theft, loss, or disc damage without prohibitive friction for renters
- **Complex Reservation Cycles**: Managing date-based availability, booking approvals, extensions, and mutual return confirmations
- **Escrow & Deposit Handling**: Authorizing security deposits, processing rental fees, releasing payouts, and handling dispute refunds
- **Direct Handover & Communication**: Facilitating coordination between parties via integrated real-time messaging while maintaining platform safety
- **Platform Integrity & Moderation**: Providing administrators with tools to mediate disputes, review claims, and monitor listing quality
## The Approach
rentAGame was designed with a **transaction-first architecture**, prioritizing user trust, transparency, and operational flow at every step.
Key architectural and product decisions included:
- **State-Driven Rental Workflow**: Modeled reservations through strict state machines (pending, approved, active, returned, completed, disputed) with automated transitions and verification codes
- **Two-Tier Financial Pipeline**: Powered by Stripe to handle rental payments, pre-authorized security deposit holds, and split disbursements upon successful inspection
- **Dynamic Catalog & Discovery**: Interactive browsing filtered by console platforms (PlayStation, Xbox, Nintendo Switch), genres, geographic proximity, and availability
- **Built-in Mediation & Messaging**: Direct contextual chat per reservation with administrative oversight and dispute resolution workflows
- **Unified Portal with Filament**: Robust administrative back-office for managing listings, processing disputes, monitoring financial audits, and platform configuration
From a technical perspective:
- Built on the modern **TALL stack** (Laravel, Livewire, Tailwind CSS, Alpine.js) paired with **Filament**
- Optimized with reactive components for real-time booking calculations and schedule availability checks
- Implemented **Firebase Cloud Messaging (FCM)** for instant rental updates, reservation approvals, and chat notifications
- Backed by automated **Pest tests** covering reservation state transitions, dispute handling, and deposit lifecycle
## My Contribution
- Architected the complete backend data model, multi-status reservation engine, and deposit escrow system
- Built responsive, interactive user experiences with Livewire and Tailwind CSS
- Integrated Stripe for payments, automated deposit holds, and refund processing
- Implemented the admin management and dispute moderation portal using Filament
- Engineered real-time chat, transactional notifications, and review mechanisms
- Wrote automated Pest test suites ensuring reliable financial and booking business logic
## Outcome
The platform provides a complete end-to-end ecosystem that:
- Lowers the barrier to accessing console games through affordable short-term rentals
- Protects game owners through automated security deposits and verified user profiles
- Streamlines the entire rental cycle from discovery to return confirmation with minimal friction
- Offers a production-grade administrative dashboard for managing community safety and financial operations
## Takeaways
C2C asset-sharing platforms succeed or fail on trust mechanisms and state consistency.
Building rentAGame demonstrated that **strict state modeling, seamless escrow mechanics, and clear dispute workflows** are the foundation of a successful peer-to-peer marketplace.',
                    'fr' => '# rentAGame — Conception d’une marketplace de location de jeux vidéo entre particuliers
rentAGame est une **marketplace C2C conçue pour connecter les passionnés de jeux vidéo**, permettant de proposer et louer des jeux physiques au sein d\'un environnement fluide et sécurisé.
## Le défi
- Sécuriser les transactions et protéger les biens des propriétaires (gestion des cautions et risques de dégradation)
- Gérer un cycle de réservation complexe (disponibilités, approbations, remises et retours)
- Mettre en place un système de paiement avec retenue de garantie et reversement automatisé
- Faciliter les échanges entre utilisateurs tout en encadrant la médiation en cas de litige
- Offrir une expérience fluide sur mobile et desktop avec un back-office complet
## L’approche
- Cycle de réservation modélisé par des machines à états strictes (de la demande à la restitution)
- Intégration financière complète avec Stripe (paiements, blocage des cautions, remboursements)
- Recherche et catalogue interactifs avec filtres par plateforme, genre et géolocalisation
- Messagerie en temps réel contextuelle à chaque réservation et notifications instantanées
- Back-office d\'administration avec Filament pour la modération des annonces et la résolution des litiges
## Ma contribution
- Architecture complète de la base de données et de la logique métier (backend & frontend)
- Développement des composants réactifs avec la stack TALL (Laravel, Livewire, Tailwind CSS)
- Intégration de Stripe pour les flux de paiement et la gestion des cautions
- Création du panneau d\'administration et de gestion des litiges sous Filament
- Conception de la messagerie intégrée et des notifications push (FCM)
- Couverture de tests automatisés avec Pest pour valider les règles financières et de réservation
## Résultat
Une plateforme clé en main qui :
- Démocratise l\'accès aux jeux vidéo physiques à moindre coût
- Sécurise propriétaires et locataires grâce aux cautions automatiques et aux évaluations
- Automatise le cycle de vie complet de la location
- Fournit aux administrateurs une visibilité totale sur l\'activité et les litiges
## Conclusion
Ce projet prouve que la réussite d\'une marketplace de partage repose avant tout sur **la rigueur des machines à états, la sécurité des flux financiers et la clarté de l\'expérience utilisateur**.',
                    'ar' => '# rentAGame — تطوير منصة وسوق إلكتروني لتأجير ألعاب الفيديو بين الأفراد
rentAGame هي **منصة وسوق مجتمعي يربط بين عشاق ألعاب الفيديو وأصحاب الألعاب**، ويتيح عرض وتأجير الأشرطة والأقراص الفيزيائية بأمان وموثوقية عالية.
## التحدي
- حماية ممتلكات الملاك من التلف أو الفقدان دون تعقيد تجربة الاستئجار
- إدارة دورة الحجز المعقدة (التوافر الزمني، الموافقة، التسليم، والاسترجاع)
- معالجة المدفوعات واحتجاز مبالغ التأمين (Security Deposits) وإعادة تحويلها
- تسهيل التواصل والتنسيق المباشر بين الطرفين ضمن بيئة آمنة
- توفير أدوات إشرافية لإدارة النزاعات وحل الخلافات وضمان جودة المنصة
## الحل
- نمذجة دورة الحجز وفق حالات دقيقة ومنظمة من الطلب حتى إتمام التسليم والتقييم
- تكامل مالي مرن وآمن عبر Stripe لحجز مبالغ التأمين والدفع والتحويلات
- محرك بحث متقدم مع فلاتر حسب المنصة (PlayStation, Xbox, Switch) والتصنيف والموقع
- نظام محادثة فوري مخصص لكل حجز مع إشعارات دفع فورية (FCM)
- لوحة تحكم إدارية متكاملة عبر Filament لمراقبة النشاط وحل النزاعات والتحكيم
## مساهمتي
- تصميم وهندسة كامل البنية التحتية البرمجية للواجهة والخلفية (Full-stack)
- تطوير واجهات تفاعلية وسريعة باستخدام TALL Stack (Laravel, Livewire, Tailwind CSS)
- دمج بوابة الدفع Stripe لإدارة الحجوزات، الودائع، وعمليات الاسترجاع
- بناء لوحة التحكم الإدارية ونظام الوساطة في النزاعات عبر Filament
- تطوير نظام المحادثة الفورية، التقييمات، والإشعارات
- كتابة اختبارات آلية شاملة عبر Pest لضمان صحة التدفقات المالية والمنطقية
## النتيجة
منصة متكاملة تحقق:
- بديلاً اقتصادياً مميزاً لشراء الألعاب عبر الإيجار المؤقت
- حماية موثوقة لممتلكات المستخدمين عبر ودائع الضمان والتحقق من الهوية
- تدفقاً سلساً لعملية التأجير من البحث حتى استرجاع اللعبة
- سيطرة إدارية كاملة لإدارة النزاعات وضمان سلامة التعاملات
## الخلاصة
يوضح هذا المشروع أن نجاح أسواق المشاركة التشاركية (P2P) يعتمد أساساً على **دقة نمذجة الحالات، موثوقية المعاملات المالية، وسلاسة بناء الثقة بين المستخدمين**.',
                ],
            ],
            [
                'company' => null,
                'slug' => Str::slug('SaaS Central'),
                'type' => ProjectType::PROJECT,
                'name' => 'SaaS Central',
                'header' => [
                    'en' => 'Centralized software licensing authority, release distribution platform, and client SDK.',
                    'fr' => 'Plateforme centralisée de gestion de licences logicielles, distribution de versions et SDK client.',
                    'ar' => 'منصة مركزية لإدارة تراخيص البرمجيات وتوزيع الإصدارات مع حزمة تطوير (SDK) للعملاء.',
                ],
                'description' => [
                    'en' => 'End-to-end software licensing and distribution ecosystem combining a Filament authority platform with a PHP/Laravel & NativePHP client SDK for cryptographic EdDSA entitlements, challenge-response device binding, and offline activation.',
                    'fr' => 'Écosystème complet de gestion de licences et de distribution logicielle alliant une plateforme d’administration Filament à un SDK client PHP/Laravel et NativePHP avec jetons EdDSA, liaison d’appareils par défi-réponse et activation hors ligne.',
                    'ar' => 'منظومة متكاملة لترخيص وتوزيع البرمجيات تجمع بين لوحة تحكم مركزية بـ Filament وحزمة SDK لتطبيقات PHP/Laravel وNativePHP، مع توقيع رقمي EdDSA وربط الأجهزة والتفعيل دون اتصال.',
                ],
                'link' => 'null',
                'main_tags' => [
                    ProjectRole::BACKEND,
                    ProjectRole::FULLSTACK,
                ],
                'is_featured' => false,
                'is_in_progress' => false,
                'tags' => [
                    'Software Licensing',
                    'Cryptography (Ed25519 / RSA)',
                    'Laravel & Filament',
                    'Client SDK',
                    'NativePHP',
                    'Offline Activation',
                    'Release Management',
                ],
                'start' => '2026-10-16',
                'end' => '2026-11-03',
                'details' => [
                    'en' => '# SaaS Central — Cryptographic Software Licensing Authority & Client SDK Ecosystem
SaaS Central is a **complete software licensing, entitlement management, and release distribution ecosystem**, engineered as a unified platform pairing a centralized authority backend (**`saas-central`**) with a lightweight client integration package (**`saas-central/licensing`**).
The project solves the problem of protecting commercial desktop (NativePHP) and web (Laravel/PHP) applications across both connected and air-gapped environments without relying on fragile phone-home checks.
## The Challenge
Distributing commercial on-premise and desktop PHP applications introduces critical security and operational challenges:
- **Untrusted Client Environments**: Preventing license tampering, key sharing, or local bypasses when application code runs on customer hardware
- **Air-Gapped & Offline Deployments**: Supporting machines with restricted or zero internet access while enforcing strict device capacity limits
- **Cryptographic Key & Trust Management**: Establishing asymmetric trust for both entitlement verification and release binary authenticity without exposing private signing keys
- **Seamless Application Gating**: Blocking unauthorized launches in NativePHP Desktop and Laravel web apps while offering a branded, frictionless activation flow
- **Lifecycle & Audit Visibility**: Managing single-product and bundle grants, fixed-term expirations, suspensions, revocations, and device slot releases
## The Approach
The ecosystem was designed around a **zero-trust cryptographic protocol** split across the central authority server and the client SDK:
- **Central Licensing & Catalog Authority (`saas-central`)**:
  - Filament 5 administrative back-office for managing products, multi-product bundles, customers, signed releases, and license lifecycles
  - One-time SHA-256 hashed license key issuance with immutable entitlement snapshots and granular revision tracking
  - Versioned REST API (`/api/v1`) handling online challenge-response activations, offline activation payloads, state synchronization, and slot releases
- **Cryptographic Challenge-Response & EdDSA JWTs**:
  - Client devices generate RSA keypairs and sign time-limited server challenges using OpenSSL SHA-256 to prove device identity
  - The authority issues compact **Ed25519 (EdDSA) signed entitlement JWTs** bound to the device public-key fingerprint, product code, capabilities, and validity window
- **Client SDK & NativePHP Launch Gate (`saas-central/licensing`)**:
  - Framework-agnostic PHP client and auto-discovered Laravel service provider (`LicensingClient`) for online activation, local network-free validation (`validateLocal()`), synchronization, and slot release
  - **NativePHP Desktop v2 Startup Gate** (`NativeAppServiceProvider` & `NativePhpLaunchGate`) that validates local entitlements before opening application windows, failing closed into a bundled multilingual (EN/FR/AR with RTL) activation UI
  -Runtime web middleware (`EnsureProductIsLicensed`), guided CLI installer (`saas-central:install`), and automated prebuild icon synchronization (`saas-central:sync-native-icon`)
- **Air-Gapped Offline Activation & Signed Releases**:
  - Three-step canonical JSON file exchange (`OfflineActivationRequest`) allowing disconnected target devices to generate signed request files and verify imported entitlement responses locally
  - `SecureReleaseClient` verifying pinned Ed25519 release root keys, signed manifests, and SHA-256 artifact digests before streaming release downloads
## My Contribution
- Architected the end-to-end cryptographic licensing protocol, Ed25519/RSA signing workflows, and canonical proof verification across both repositories
- Built the `saas-central` backend domain models, action-driven lifecycle engine, versioned REST APIs, and Filament 5 operations dashboard
- Engineered the `saas-central/licensing` Composer SDK with zero-network local entitlement verification, atomic file stores, and idempotent retry handling
- Developed the NativePHP Desktop v2 launch gate, Laravel runtime licensing middleware, and localized (EN/FR/AR) embedded installer/activation UI
- Implemented the secure release distribution pipeline with authenticated keyset rotation and streaming SHA-256 digest verification
- Wrote comprehensive Pest test suites covering cryptographic tamper resistance, challenge expiration, offline file exchange, and API contract lifecycles
## Outcome
Together, `saas-central` and `saas-central/licensing` deliver a production-ready licensing infrastructure that:
- Secures NativePHP desktop and Laravel web products using asymmetric cryptography rather than easily bypassed boolean checks
- Enables true offline operation and air-gapped activation while strictly binding entitlements to device key fingerprints
- Centralizes product catalogs, bundle entitlements, customer audits, and release signing under a unified Filament control plane
- Reduces integration into any new Laravel or NativePHP product to a single Composer package and Artisan setup command
## Takeaways
Designing a licensing system across both the authority server and the client runtime highlighted that **offline-first software protection depends on asymmetric cryptography, canonical payload signing, and fail-closed local state validation**.',
                    'fr' => '# SaaS Central — Plateforme d’autorité de licences cryptographiques & SDK client
SaaS Central est un **écosystème complet de gestion de licences logicielles, de contrôle des droits (entitlements) et de distribution de versions**, combinant une plateforme centrale d\'administration (**`saas-central`**) et un package SDK client (**`saas-central/licensing`**).
## Le défi
- Protéger les applications commerciales PHP/Laravel et NativePHP Desktop exécutées sur les machines des clients contre la falsification et le partage de clés
- Supporter l\'activation et la validation sur des postes hors ligne (air-gapped) tout en respectant les limites d\'appareils autorisés
- Garantir l\'authenticité des jetons de droits et des binaires de déploiement via une cryptographie asymétrique robuste
- Bloquer le démarrage des applications non licenciées tout en offrant une interface d\'activation fluide et multilingue
- Administrer le cycle de vie complet des licences (produits, bundles, durées fixes ou à vie, suspensions, révocations et audit)
## L’approche
- **Serveur d\'autorité & Back-office (`saas-central`)** : Administration sous Filament 5 (catalogue, bundles, clients, licences, clés de signature) et API REST v1 avec hachage SHA-256 des clés et instantanés de droits
- **Protocole Défi-Réponse & Jetons EdDSA** : Preuve de possession de l\'appareil par signature RSA (OpenSSL SHA-256) et émission de JWT signés en **Ed25519 (EdDSA)** liés à l\'empreinte de clé publique de l\'appareil
- **SDK Client & Gate NativePHP (`saas-central/licensing`)** : Validation locale hors réseau (`validateLocal()`), adaptateur de démarrage NativePHP Desktop v2 (`NativePhpLaunchGate`) en mode *fail-closed*, middleware web Laravel et commande d\'installation guidée (`saas-central:install`)
- **Activation hors ligne & Releases signées** : Échange de fichiers JSON signés pour les environnements isolés et client de téléchargement sécurisé (`SecureReleaseClient`) vérifiant les manifestes signés et empreintes SHA-256
- **Interface d\'activation embarquée** : UI d\'activation réactive avec branding dynamique et support natif Anglais, Français et Arabe (RTL)
## Ma contribution
- Conception du protocole cryptographique de bout en bout (Ed25519, RSA, signatures canoniques et idempotence)
- Développement du backend `saas-central` sous Laravel 13 et Filament 5 (modèles, actions métier, API v1 et journalisation d\'audit)
- Création du package Composer `saas-central/licensing` (client HTTP natif, stockage atomique, vérificateur de JWT et gestionnaire d\'état local)
- Intégration du verrouillage au démarrage pour NativePHP Desktop v2, de la synchronisation d\'icônes prebuild et de l\'interface d\'activation multilingue
- Mise en place d\'une suite complète de tests automatisés sous Pest (scénarios de falsification, expiration, hors ligne et cycle de vie API)
## Résultat
Une infrastructure de licence de bout en bout qui :
- Sécurise les applications desktop et web grâce à des preuves cryptographiques vérifiables hors ligne
- Permet l\'activation sur réseaux isolés par échange de fichiers signés liés à l\'appareil
- Centralise la gestion commerciale des produits, bundles et versions logicielles dans un back-office unique
- S\'intègre dans n\'importe quel projet Laravel ou NativePHP en quelques minutes
## Conclusion
Ce projet démontre que la protection d\'applications distribuées repose sur **la cryptographie asymétrique, la validation locale déterministe en mode fail-closed et une séparation stricte entre l\'autorité de signature et le client**.',
                    'ar' => '# SaaS Central — منظومة مركزية لإدارة تراخيص البرمجيات وحزمة SDK للعملاء
SaaS Central هي **منظومة متكاملة لإدارة تراخيص البرمجيات والتحقق من الصلاحيات وتوزيع الإصدارات**، تجمع بين منصة مركزية للإدارة (**`saas-central`**) وحزمة برمجية للعملاء (**`saas-central/licensing`**).
## التحدي
- حماية تطبيقات سطح المكتب (NativePHP) وتطبيقات الويب (Laravel) التي تعمل على أجهزة العملاء من التلاعب أو مشاركة مفاتيح الترخيص
- دعم التفعيل والتحقق من التراخيص في البيئات المعزولة عن الإنترنت (Air-Gapped / Offline) مع ضبط عدد الأجهزة المسموح بها
- بناء ثقة تشفيرية غير متماثلة (Asymmetric Cryptography) لتوقيع الصلاحيات والتحقق من سلامة ملفات الإصدارات
- منع تشغيل التطبيقات غير المرخصة تلقائياً مع توفير واجهة تفعيل مدمجة وسلسة بعدة لغات
- إدارة دورة حياة التراخيص بالكامل (المنتجات الفردية، الحزم Bundles، التراخيص المؤقتة أو الدائمة، الإيقاف، الإلغاء، وسجلات التدقيق)
## الحل
- **منصة الإدارة المركزية (`saas-central`)**: لوحة تحكم مبنية بـ Filament 5 لإدارة الكتالوج والعملاء والتراخيص والإصدارات، مع واجهات REST API v1 وتخزين آمن لمفاتيح الترخيص عبر SHA-256
- **التحقق عبر Challenge-Response وتوقيع EdDSA**: إثبات هوية الجهاز عبر مفاتيح RSA وتوقيع التحديات، وإصدار شهادات صلاحيات رقمية بصيغة JWT موقعة بخوارزمية **Ed25519 (EdDSA)** ومرتبطة ببصمة المفتاح العام للجهاز
- **حزمة العميل وبوابة NativePHP (`saas-central/licensing`)**: مكتبة PHP وLaravel توفر التحقق المحلي الفوري دون اتصال (`validateLocal()`)، وبوابة إقلاع لتطبيقات NativePHP Desktop v2 (`NativePhpLaunchGate`) تمنع فتح التطبيق عند غياب الترخيص وتوجه المستخدم لواجهة التفعيل، بالإضافة إلى Middleware للويب وأمر إعداد تفاعلي (`saas-central:install`)
- **التفعيل دون اتصال وتأمين الإصدارات**: آلية تبادل ملفات JSON موقعة لتفعيل الأجهزة غير المتصلة بالإنترنت، مع عميل تحميل آمن (`SecureReleaseClient`) يتحقق من التوقيعات الرقمية وبصمة SHA-256 قبل اعتماد التحديثات
- **واجهة تفعيل مدمجة متعددة اللغات**: شاشة تفعيل تدعم الهوية البصرية للمنتج وتعمل باللغات العربية (مع دعم RTL) والإنجليزية والفرنسية
## مساهمتي
- هندسة البروتوكول التشفيري المتكامل للتراخيص وتوقيعات Ed25519/RSA عبر المنصة المركزية وحزمة العميل
- تطوير النظام الخلفي `saas-central` باستخدام Laravel 13 وFilament 5 وواجهات API v1 وسجلات التدقيق
- بناء حزمة Composer القابلة لإعادة الاستخدام `saas-central/licensing` مع التخزين الذري الآمن والتحقق المحلي من التوقيعات
- تطوير بوابة الحماية لتطبيقات NativePHP Desktop v2 ومزامنة أيقونات البناء وواجهة التفعيل المدمجة
- كتابة اختبارات شاملة باستخدام Pest لتغطية حالات التلاعب التشفيري، انتهاء الصلاحية، والتفعيل المتصل وغير المتصل
## النتيجة
بنية تحتية متكاملة للترخيص تحقق:
- حماية قوية لتطبيقات سطح المكتب والويب عبر التشفير غير المتماثل بدلاً من الفحوصات التقليدية القابلة للتجاوز
- دعماً كاملاً للعمل والتفعيل دون اتصال بالإنترنت مع ربط صارم للترخيص ببصمة الجهاز
- إدارة مركزية موحدة للمنتجات والحزم والعملاء والإصدارات من خلال لوحة تحكم احترافية
- سهولة دمج نظام التراخيص في أي تطبيق Laravel أو NativePHP جديد خلال دقائق
## الخلاصة
يؤكد هذا المشروع أن حماية البرمجيات الموزعة تتطلب **اعتماد التشفير غير المتماثل، التحقق المحلي الصارم (Fail-Closed)، والفصل الواضح بين سلطة التوقيع وبيئة تشغيل العميل**.',
                ],
            ],
            [
                'company' => null,
                'slug' => Str::slug('chaderna'),
                'type' => ProjectType::PROJECT,
                'name' => 'chaderna',
                'header' => [
                    'en' => 'AI-powered Algeria travel discovery, collaborative trip planning, and smart itinerary platform.',
                    'fr' => 'Plateforme intelligente de découverte touristique en Algérie, de planification collaborative et d’itinéraires assistés par IA.',
                    'ar' => 'منصة ذكية لاكتشاف السياحة في الجزائر، التخطيط التعاوني للرحلات، وبناء المسارات السياحية بالذكاء الاصطناعي.',
                ],
                'description' => [
                    'en' => 'Full-stack travel ecosystem pairing a Laravel & Filament backend platform with a mobile-first Vue 3 & TypeScript consumer app for mood-based discovery, swipe exploration, collaborative itineraries, group expense splitting, and AI travel assistance across Algeria.',
                    'fr' => 'Écosystème touristique complet alliant un backend Laravel & Filament à une application mobile-first Vue 3 & TypeScript pour la découverte par humeur, la planification collaborative, le partage des dépenses et l’assistance voyage par IA à travers l’Algérie.',
                    'ar' => 'منظومة سياحية متكاملة تجمع بين منصة خلفية بـ Laravel وFilament وتطبيق ويب تفاعلي بـ Vue 3 وTypeScript لاكتشاف الوجهات حسب المزاج، التخطيط التعاوني للرحلات، تقسيم المصاريف، والمساعد السياحي الذكي عبر ولايات الجزائر.',
                ],
                'link' => 'null',
                'main_tags' => [
                    ProjectRole::FULLSTACK,
                ],
                'is_featured' => true,
                'is_in_progress' => true,
                'tags' => [
                    'Laravel & Filament',
                    'Vue 3 & TypeScript',
                    'AI Travel Agent',
                    'Collaborative Planning',
                    'Expense Splitting',
                    'Geospatial & Leaflet',
                    'Tailwind v4',
                ],
                'start' => '2026-09-25',
                'end' => '2026-11-18',
                'details' => [
                    'en' => '# chaderna — AI-Powered Travel Discovery & Collaborative Trip Planning Ecosystem
chaderna is a **comprehensive travel discovery and collaborative trip-planning platform for Algeria**, architected as a decoupled full-stack ecosystem pairing a canonical **Laravel 13 + Filament 5 backend API and administration platform** with a **mobile-first Vue 3 + TypeScript consumer application**.
The project addresses fragmented local tourism data and the friction of coordinating group travel by combining curated geospatial discovery, real-time itinerary collaboration, group expense settlements, and conversational AI planning into one seamless experience.
## The Challenge
Building a modern travel and group-planning platform tailored to Algerian destinations introduces several product and engineering challenges:
- **Fragmented Local Discovery**: Aggregating, verifying, and organizing places, seasonal opening hours, and activities across 58 Wilayas and communes into rich, mood-driven recommendations
- **Single-Day vs. Multi-Day Planning Friction**: Allowing users to spin up lightweight single-day "Quick Plans" on the go while also supporting complex multi-day group trips
- **Group Coordination & Consensus**: Managing trip invitations, collaborative itinerary building, activity proposals, and democratic group voting without chaotic external chat threads
- **Shared Travel Finances**: Tracking multi-payer group expenses, custom split ratios, real-time member balances, and debt settlements during a trip
- **Intelligent Personalization & Governance**: Providing context-aware AI travel assistance while giving administrators and B2B partners tools to moderate community submissions and manage promoted listings
## The Approach
chaderna was engineered with a **decoupled API-first and mobile-first architecture**, separating the high-throughput operational backend from an Atomic Design consumer client.
Key architectural and product decisions included:
- **Mood & Swipe Discovery Engine**: Personalized exploration filtering destinations, places, and timed activity occurrences by mood, tags, Wilaya availability (`kazistm/algeria-geo`), and seasonal rules, accessible via feed browsing, interactive swipe decks, and Leaflet maps
- **Quick Plans & Live Execution Engine**: Instant single-day itinerary builder with offline-to-online sync, dynamic schedule recalculation, live progress tracking during execution, and one-click conversion into full multi-day trips
- **Collaborative Trips & Proposal Voting**: Multi-member trip workspaces featuring day-by-day itinerary scheduling, member role management, and a proposal/voting system for group decision-making
- **Integrated Group Budgeting & Settlements**: Built-in financial ledger supporting categorized trip budgets, custom expense shares across members, automated net balance calculation, and settlement recording
- **AI Travel Copilot (`Laravel AI SDK`)**: Contextual AI explanations for place recommendations, itinerary pacing, and budget health, paired with an interactive "Ask Agent" conversational assistant capable of executing planning actions
- **Clustered Filament 5 Control Plane & Data Pipelines**: Four domain clusters (`Travel`, `Content`, `Partners`, `System`) managing external data source ingestion, community place submissions, content reports, B2B partner subscriptions, and audit logs
From a technical perspective:
- **Backend Platform**: Built on **Laravel 13**, **PHP 8.4+**, **Filament 5**, **Laravel Sanctum**, **Fortify**, and **Socialite** (OAuth), powered by action-oriented domain logic (`app/Actions/*`)
- **Consumer Application**: Built on **Vue 3 (Composition API)**, **TypeScript**, **Pinia 3**, **Vue Router 4**, and **Tailwind CSS v4** with OKLCH semantic tokens and strict **Atomic Design** (Atoms, Molecules, Organisms, AppShells)
- **Real-Time & Push Notifications**: Integrated **Firebase Cloud Messaging (FCM)** for trip invitations, friend requests, proposal votes, and live plan updates
- **Quality Assurance**: Backed by automated **Pest** feature/unit test suites on the backend and **Vitest + vue-tsc** verification on the client
## My Contribution
- Architected the decoupled backend REST API (`/api/v1`) and the Atomic Design Vue 3 + TypeScript consumer application
- Engineered the discovery engine, geospatial Wilaya/commune integration, swipe preference tracking, and interactive Leaflet map views
- Built the Quick Plan execution workflow, dynamic schedule recalculation engine, and multi-day collaborative Trip state management
- Implemented the group budgeting, multi-member expense splitting, balance calculation, and settlement engine
- Integrated the Laravel AI SDK for contextual recommendation/itinerary/budget explanations and actionable conversational chat
- Developed the clustered Filament 5 administration back-office covering catalog curation, data ingestion pipelines, moderation, and B2B partner monetization
- Wrote comprehensive Pest and Vitest test suites covering API contracts, collaborative permissions, financial calculations, and UI components
## Outcome
The platform delivers a unified end-to-end travel ecosystem that:
- Transforms how travelers discover Algerian destinations through mood-driven feeds, swipe cards, and interactive maps
- Eliminates group travel friction by unifying itinerary proposals, voting, live schedule execution, and expense splitting in one app
- Enhances decision-making with an integrated AI travel assistant that explains recommendations and optimizes itineraries
- Provides a scalable back-office for content moderation, external data synchronization, and partner monetization
## Takeaways
Modern consumer travel applications require more than static directories—they thrive on **contextual discovery, frictionless social coordination, and actionable AI**.
Building chaderna demonstrated how pairing a **strict action-driven Laravel + Filament backend with a type-safe Atomic Design Vue 3 client** enables complex collaborative and AI-assisted workflows with a polished mobile-first user experience.',
                    'fr' => '# chaderna — Écosystème intelligent de découverte touristique et de planification collaborative
chaderna est une **plateforme complète de découverte touristique et de planification de voyages collaboratifs en Algérie**, conçue autour d\'une architecture découplée associant un **backend API Laravel 13 + Filament 5** à une **application cliente mobile-first en Vue 3 + TypeScript**.
## Le défi
- Centraliser et structurer les données touristiques locales (lieux, horaires saisonniers, événements) à travers les 58 wilayas et communes d\'Algérie
- Offrir à la fois une planification rapide à la journée (*Quick Plans*) et une gestion complète de voyages de groupe sur plusieurs jours
- Coordonner les décisions de groupe (invitations, propositions d\'étapes, votes démocratiques et ajustements d\'horaires en temps réel)
- Gérer la comptabilité de voyage entre amis (budgets, partage personnalisé des dépenses, calcul des soldes et remboursements)
- Intégrer un assistant IA contextuel tout en fournissant un back-office robuste pour la modération et les partenaires B2B
## L’approche
- **Moteur de découverte par humeur & Swipe** : Exploration personnalisée par wilaya (`kazistm/algeria-geo`), humeur, tags et saisonnalité via un flux interactif, un mode *swipe* et une carte Leaflet
- **Quick Plans & Exécution en direct** : Générateur d\'itinéraires d\'une journée avec recalcul automatique des horaires, suivi de progression sur le terrain et conversion en voyage multi-jours
- **Voyages collaboratifs & Système de vote** : Espaces partagés permettant aux membres de proposer des activités, voter sur l\'itinéraire et synchroniser leur programme jour par jour
- **Gestion du budget & Partage des frais** : Suivi des dépenses de groupe, répartition personnalisée entre participants, calcul automatique des équilibres financiers et règlement des dettes
- **Copilote IA (`Laravel AI SDK`)** : Explications intelligentes des recommandations, de l\'équilibre budgétaire et du rythme d\'itinéraire, complétées par un agent conversationnel capable d\'exécuter des actions
- **Back-office Filament 5 & Pipelines de données** : Administration organisée en clusters (`Travel`, `Content`, `Partners`, `System`) gérant l\'ingestion de sources externes, les soumissions communautaires et les abonnements partenaires
## Ma contribution
- Architecture complète de l\'API REST (`/api/v1`) sous Laravel 13 et de la SPA mobile-first Vue 3 / TypeScript suivant l\'Atomic Design
- Développement du moteur de découverte géospatiale, du système de swipe et de la cartographie interactive Leaflet
- Conception du moteur de *Quick Plan*, du recalcul dynamique d\'horaires et des fonctionnalités collaboratives de voyage (propositions et votes)
- Implémentation du module financier de gestion de budget, partage de dépenses et calcul des remboursements entre membres
- Intégration du SDK Laravel AI pour l\'assistant conversationnel et les explications contextuelles, ainsi que Firebase (FCM) pour les notifications push
- Création du portail d\'administration Filament 5 et couverture de tests automatisés avec Pest et Vitest
## Résultat
Un écosystème touristique clé en main qui :
- Valorise le patrimoine touristique algérien via une expérience mobile moderne, fluide et personnalisée
- Réunit dans une seule application la découverte, la construction d\'itinéraires à plusieurs et la gestion des dépenses de groupe
- Accompagne les voyageurs grâce à une IA explicative et actionnable à chaque étape du séjour
- Offre aux administrateurs et partenaires une plateforme structurée pour l\'enrichissement et la monétisation du catalogue
## Conclusion
Ce projet démontre qu\'une plateforme touristique moderne gagne en impact lorsqu\'elle combine **découverte contextuelle, collaboration sociale en temps réel et intelligence artificielle** au sein d\'une architecture découplée Laravel et Vue 3.',
                    'ar' => '# chaderna — منظومة ذكية لاكتشاف السياحة والتخطيط التعاوني للرحلات في الجزائر
chaderna هي **منصة متكاملة لاكتشاف الوجهات السياحية والتخطيط التعاوني للرحلات في الجزائر**، صُممت ببنية برمجية مفصولة (Decoupled Architecture) تجمع بين **منصة خلفية ولوحة تحكم مبنية بـ Laravel 13 وFilament 5** و**تطبيق موجه للمستخدمين (Mobile-First) مبني بـ Vue 3 وTypeScript**.
## التحدي
- تجميع وتنظيم البيانات السياحية المحلية (الأماكن، أوقات العمل الموسمية، والفعاليات) عبر 58 ولاية وبلدية في الجزائر ضمن تجربة استكشاف ذكية
- التوفيق بين التخطيط السريع لليوم الواحد (*Quick Plans*) والتخطيط الجماعي المفصل للرحلات متعددة الأيام
- تسهيل التنسيق بين الأصدقاء وأعضاء الرحلة (الدعوات، اقتراح الأنشطة، التصويت الجماعي، وتعديل الجداول الزمنية)
- إدارة المصاريف المشتركة أثناء الرحلة (تحديد الميزانية، تقسيم النفقات بنسب مخصصة، حساب الأرصدة، وتسوية الديون)
- دمج مساعد ذكاء اصطناعي سياقي مع توفير لوحة تحكم إدارية لمراجعة مساهمات المجتمع وإدارة اشتراكات الشركاء
## الحل
- **محرك استكشاف حسب المزاج والموقع**: تصفح مخصص حسب الولاية (`kazistm/algeria-geo`) والمزاج والوسوم والموسم عبر واجهة البطاقات التفاعلية (Swipe)، قوائم الاستكشاف، والخرائط التفاعلية (Leaflet)
- **التخطيط السريع (Quick Plans) والتنفيذ الحي**: بناء مسارات يومية فورية مع إعادة حساب الأوقات تلقائياً، تتبع التقدم أثناء الزيارة، وإمكانية تحويل الخطة إلى رحلة كاملة متعددة الأيام
- **الرحلات التعاونية ونظام التصويت**: مساحة عمل مشتركة تتيح لأعضاء الرحلة بناء الجدول اليومي، طرح المقترحات، والتصويت عليها بشكل تفاعلي
- **إدارة الميزانية وتقسيم المصاريف**: نظام محاسبي مدمج لتسجيل نفقات الرحلة، توزيع الحصص بين المشاركين، وحساب المستحقات والتسويات المالية بدقة
- **المساعد السياحي بالذكاء الاصطناعي (`Laravel AI SDK`)**: تحليلات ذكية لتفسير التوصيات وتوازن المسار والميزانية، مع محادثة تفاعلية قادرة على تنفيذ إجراءات التخطيط مباشرة
- **لوحة تحكم Filament 5 ومزامنة البيانات**: إدارة مقسمة إلى قطاعات (`Travel`, `Content`, `Partners`, `System`) لإدارة مصادر البيانات الخارجية، مقترحات المستخدمين، البلاغات، وخطط اشتراك الشركاء
## مساهمتي
- هندسة وتطوير واجهات REST API (`/api/v1`) باستخدام Laravel 13 وتطبيق الويب التفاعلي باستخدام Vue 3 وTypeScript وPinia وفق منهجية Atomic Design
- بناء محرك الاستكشاف الجغرافي، نظام السحب التفاعلي (Swipe)، والخرائط التفاعلية عبر Leaflet
- تطوير محرك الخطط السريعة (Quick Plans)، خوارزميات جدولة الأوقات، ونظام الرحلات الجماعية والتصويت
- برمجة نظام الميزانية المشتركة، تقسيم المصاريف، وحساب التسويات المالية بين أعضاء الرحلة
- دمج Laravel AI SDK لتشغيل المساعد السياحي الذكي ودمج إشعارات الدفع الفورية عبر Firebase (FCM)
- بناء لوحة الإدارة الشاملة بـ Filament 5 وكتابة اختبارات آلية شاملة باستخدام Pest وVitest
## النتيجة
منظومة سياحية متكاملة تحقق:
- تجربة عصرية ومبتكرة لاكتشاف المعالم والوجهات السياحية في الجزائر حسب اهتمامات ومزاج المستخدم
- توحيد مراحل السفر الجماعي من الاستكشاف والتصويت على المسار إلى متابعة التنفيذ وتقسيم المصاريف في تطبيق واحد
- إثراء تجربة المسافر عبر ذكاء اصطناعي يشرح الخيارات ويساعد في تحسين جدول الرحلة وميزانيتها
- بنية إدارية وتجارية قابلة للتوسع لإدارة المحتوى السياحي وشراكات المؤسسات
## الخلاصة
يوضح مشروع chaderna أن نجاح تطبيقات السياحة الحديثة يعتمد على **الجمع بين الاستكشاف الذكي، التخطيط الاجتماعي التفاعلي، والذكاء الاصطناعي السياقي** ضمن بنية تقنية متينة تجمع بين قوة Laravel ومرونة Vue 3.',
                ],
            ],

            [
                'company' => null,
                'slug' => Str::slug('Kasa Pos'),
                'type' => ProjectType::PROJECT,
                'name' => 'Kasa Pos',
                'header' => [
                    'en' => 'Unified point-of-sale, kitchen display, and inventory management platform for retail and hospitality.',
                    'fr' => 'Plateforme unifiée de point de vente (POS), d’affichage cuisine (KDS) et de gestion des stocks pour le commerce et la restauration.',
                    'ar' => 'منصة موحدة لنقاط البيع (POS)، شاشات المطبخ (KDS)، وإدارة المخزون والإنتاج للمطاعم وقطاع التجزئة.',
                ],
                'description' => [
                    'en' => 'Full-featured POS and back-office management system combining fast counter checkout, interactive floor plan and table service, real-time Kitchen Display System (KDS), versioned recipe costing, batch production, and multi-location inventory control.',
                    'fr' => 'Système complet de caisse et de gestion back-office intégrant l’encaissement rapide au comptoir, le service à table avec plan de salle interactif, l’affichage cuisine (KDS) en temps réel, le calcul du coût des recettes versionnées, la production par lots et la gestion des stocks multi-emplacements.',
                    'ar' => 'نظام متكامل لنقاط البيع وإدارة العمليات يجمع بين البيع السريع، إدارة الطاولات والصالات التفاعلية، شاشات تحضير الطلبات الفورية (KDS)، تسعير الوصفات متعددة الإصدارات، الإنتاج التشغيلي، والرقابة المخزنية متعددة المواقع.',
                ],
                'link' => null,
                'main_tags' => [
                    ProjectRole::FULLSTACK,
                ],
                'is_featured' => false,
                'is_in_progress' => true,
                'tags' => [
                    'POS & Hospitality',
                    'Laravel',
                    'Inertia.js',
                    'Vue 3',
                    'Tailwind CSS',
                    'KDS & Floor Plan',
                    'Inventory & ERP',
                ],
                'start' => '2026-10-28',
                'end' => '2026-11-18',
                'details' => [
                    'en' => '# Chaderna — Unified POS, Kitchen Display & Inventory Operations Platform
Chaderna is a **modern point-of-sale and operational management platform** engineered for cafés, restaurants, bakeries, and retail businesses, bridging frontline counter speed with deep back-office inventory and production control.
The project addresses the fragmentation between front-of-house checkout terminals, kitchen preparation stations, and back-office stock management by unifying them into a single, modular, trilingual (EN/FR/AR) system.
## The Challenge
Building a production-grade hospitality and retail POS requires solving high-concurrency operational and financial challenges:
- **Frontline Speed & Resilience**: Enabling rapid order entry, modifier selection, split payments, and working order holds without UI lag
- **Complex Pricing & Catalog Rules**: Resolving dynamic price lists, product variants, modifier groups, and bundled combos in real time
- **Kitchen & Floor Coordination**: Synchronizing table sessions, floor layouts, and multi-station preparation tickets (KDS) seamlessly
- **Granular Stock & Recipe Costing**: Tracking raw ingredients across multiple locations with unit conversions, versioned recipes, batch production, waste logging, and stock audits
- **Station Security & Auditability**: Enforcing PIN-based fast station switching, role-based access control, and manager override authorizations for sensitive operations (voids, discounts, price overrides, refunds, cash drawer access)
## The Approach
Chaderna was architected around **domain-driven service layers and strict transactional integrity**, ensuring every sale, stock movement, and kitchen ticket remains auditable and consistent.
Key architectural and product decisions included:
- **Modular Business Onboarding**: Preset-driven setup wizard that tailors active modules, tax profiles, currencies, and appearance to the business type
- **Dual Frontline Modes (Counter & Table Service)**: Dedicated touch-friendly POS counter alongside an interactive service-area floor plan for managing table occupancy, open tabs, and order settlement
- **Real-Time Kitchen Display System (KDS)**: Station-routed preparation tickets with live stream updates and line-level status transitions
- **End-to-End Supply & Production Pipeline**: Versioned recipe builder with automated cost calculation, batch production workflows (converting raw inputs into finished outputs), supplier purchase orders, and multi-step stock count approvals
- **Smart Catalog Import Engine**: Spreadsheet parser (`PhpSpreadsheet`) with enum detection, entity analysis, validation previews, and reusable mapping profiles
From a technical perspective:
- Built on **Laravel 13**, **Inertia.js v3**, **Vue 3**, and **Tailwind CSS v4** (`shadcn-vue` / `reka-ui`)
- Engineered with idempotent checkout pipelines, sequential document numbering, and immutable audit event logs
- Full internationalization (i18n) with **English, French, and RTL Arabic** support across management and POS interfaces
- Verified by comprehensive **PHPUnit** feature/unit test suites and **Vitest** frontend component tests
## My Contribution
- Designed and built the full-stack architecture across catalog, pricing, POS checkout, table service, KDS, inventory, recipes, production, and purchasing domains
- Implemented the interactive Vue 3 POS terminal, table layout editor, and real-time KDS station views using Inertia.js
- Engineered the dynamic pricing resolver, recipe versioning and costing engine, and unit conversion system
- Built the PIN-based station authentication, manager override workflows, and granular role-permission matrix
- Created the multi-step spreadsheet catalog importer/exporter with profile persistence
- Wrote automated backend (PHPUnit) and frontend (Vitest) test suites covering critical financial, inventory, and operational flows
## Outcome
The platform delivers a cohesive operational ecosystem that:
- Accelerates frontline checkout and table turnover with an intuitive, zero-friction POS interface
- Eliminates kitchen communication bottlenecks through station-specific KDS routing
- Gives business owners exact visibility into food costs, batch yields, shrinkage/waste, and multi-location stock levels
- Protects revenue through strict manager override controls and comprehensive audit trails
## Takeaways
Hospitality and retail systems demand **absolute precision in state transitions, inventory ledger math, and frontline ergonomics**.
Building Chaderna demonstrated that combining a reactive Single-Page Application feel (Inertia + Vue 3) with a strictly typed, service-oriented Laravel backend produces a fast, resilient, and deeply capable ERP/POS solution.',
                    'fr' => '# Chaderna — Plateforme unifiée de Point de Vente (POS), KDS et Gestion des Stocks
Chaderna est une **plateforme moderne de point de vente et de gestion opérationnelle** conçue pour les cafés, restaurants, boulangeries et commerces de détail, alliant la rapidité d\'encaissement en frontal à la rigueur d\'un ERP de gestion de stock et de production en back-office.
## Le défi
- Assurer une prise de commande ultra-rapide au comptoir (variantes, modificateurs, menus/combos, commandes en attente et paiements multiples)
- Coordonner en temps réel la salle (plan de table interactif) et les postes de préparation en cuisine (KDS)
- Gérer des règles tarifaires dynamiques (listes de prix, promotions, remises et contournements managériaux)
- Suivre les stocks au gramme près sur plusieurs emplacements avec conversions d\'unités, fiches recettes versionnées, production par lots, pertes et inventaires
- Sécuriser les terminaux avec changement rapide d\'employé par code PIN, contrôle d\'accès par rôle et autorisation managériale pour les opérations sensibles (annulations, remboursements, ouverture de tiroir-caisse)
## L’approche
- Assistant d\'initialisation modulaire adaptant l\'application au profil de l\'établissement
- Double interface d\'encaissement : comptoir rapide et gestion de salle par zones avec suivi des sessions de table
- Système d\'affichage cuisine (KDS) routé par poste de préparation avec flux en temps réel
- Chaîne complète d\'approvisionnement et de production : commandes fournisseurs, recettes versionnées avec calcul automatique des coûts, lots de production et audits de stock
- Moteur d\'import/export catalogue intelligent (analyse d\'entités, validation préalable et profils de mappage réutilisables)
- Architecture technique moderne basée sur **Laravel 13, Inertia.js v3, Vue 3 et Tailwind CSS v4**, entièrement trilingue (FR/EN/AR avec support RTL)
## Ma contribution
- Conception et développement full-stack de l\'ensemble des domaines métiers (Catalogue, Tarification, POS, Tables, KDS, Stocks, Recettes, Production, Achats)
- Création des interfaces réactives Vue 3 / Inertia pour la caisse tactile, l\'éditeur de plan de salle et les écrans KDS
- Développement du moteur de résolution de prix, du calculateur de coût de revient des recettes et du système de conversion d\'unités
- Mise en place de la sécurité des terminaux (verrouillage PIN, approbation superviseur et journal d\'audit immuable)
- Couverture de tests automatisés complète côté serveur (**PHPUnit**) et côté client (**Vitest**)
## Résultat
Une solution clé en main qui :
- Fluidifie l\'encaissement et le service à table grâce à une ergonomie pensée pour le terrain
- Synchronise instantanément la prise de commande avec les postes de préparation en cuisine
- Maîtrise les coûts matières, la production interne, les pertes et les niveaux de stock multi-sites
- Sécurise le chiffre d\'affaires grâce aux validations managériales et à la traçabilité complète des opérations
## Conclusion
Ce projet démontre que la réussite d\'un système POS/ERP repose sur **l\'équilibre entre une ergonomie frontale immédiate, la précision mathématique des mouvements de stock et une traçabilité transactionnelle sans faille**.',
                    'ar' => '# Chaderna — منصة موحدة لنقاط البيع (POS)، شاشات المطبخ (KDS) وإدارة المخزون والإنتاج
Chaderna هي **منصة متطورة لنقاط البيع وإدارة العمليات التشغيلية** مصممة للمقاهي، المطاعم، المخابز، ومتاجر التجزئة، حيث تجمع بين سرعة الكاشير في الواجهة الأمامية ودقة أنظمة تخطيط الموارد (ERP) في إدارة المخزون والوصفات والإنتاج.
## التحدي
- توفير تجربة بيع فورية وسريعة تدعم المتغيرات، الإضافات (Modifiers)، الوجبات المدمجة (Combos)، تعليق الطلبات، وتعدد طرق الدفع
- الربط اللحظي بين خدمة الطاولات (مخطط الصالات التفاعلي) وشاشات التحضير في المطبخ (KDS) حسب كل محطة عمل
- إدارة قوائم الأسعار الديناميكية وحساب التكاليف بدقة عالية
- تتبع المخزون عبر مواقع متعددة مع تحويل الوحدات، إدارة الوصفات المعتمدة على الإصدارات، تشغيل دفعات الإنتاج، تسجيل الهدر، والجرد المخزني
- تأمين محطات العمل عبر التبديل السريع برمز PIN، صلاحيات الأدوار الدقيقة، وتفويض المدير للعمليات الحساسة (الإلغاء، الخصومات، تعديل الأسعار، الاسترجاع، وفتح درج النقدية)
## الحل
- معالج إعداد ذكي يضبط وحدات النظام وإعدادات الضرائب والعملة حسب طبيعة النشاط التجاري
- واجهتا تشغيل متكاملتان: نقطة بيع سريعة (Counter POS) ونظام إدارة الصالات والطاولات التفاعلي
- نظام شاشات مطبخ (KDS) فوري يوجه التذاكر تلقائياً إلى محطات التحضير المختصة مع تحديث مباشر للحالات
- دورة إمداد وإنتاج متكاملة تشمل: أوامر الشراء والموردين، هندسة الوصفات وحساب تكلفتها، الإنتاج التشغيلي، واعتماد الجرد المخزني
- محرك استيراد وتصدير ذكي للمنتجات عبر جداول البيانات مع التحقق المسبق وحفظ قوالب المطابقة
- بنية تقنية حديثة تعتمد على **Laravel 13 و Inertia.js v3 و Vue 3 و Tailwind CSS v4** مع دعم كامل للغات الثلاث (العربية بواجهة RTL، الفرنسية، والإنجليزية)
## مساهمتي
- هندسة وتطوير النظام بالكامل (Full-stack) عبر وحدات الكتالوج، التسعير، نقاط البيع، الطاولات، شاشات المطبخ، المخزون، الوصفات، الإنتاج، والمشتريات
- بناء واجهات تفاعلية سريعة الاستجابة باستخدام Vue 3 و Inertia.js لشاشة الكاشير، مصمم الصالات، وشاشات التحضير
- تطوير محرك التسعير الديناميكي، نظام حساب تكاليف الوصفات وإصداراتها، ومحول وحدات القياس
- بناء نظام أمان المحطات عبر رمز PIN، آليات تفويض المشرفين، وسجل التدقيق الشامل (Audit Log)
- كتابة اختبارات آلية شاملة للواجهة الخلفية (**PHPUnit**) والواجهة الأمامية (**Vitest**) لضمان سلامة العمليات المالية والمخزنية
## النتيجة
منظومة تشغيلية متكاملة تحقق:
- تسريع عمليات البيع وخدمة الطاولات بواجهة مصممة خصيصاً لبيئات العمل السريعة
- القضاء على أخطاء التواصل مع المطبخ عبر التوجيه الآلي الفوري لتذاكر التحضير
- رقابة دقيقة على تكاليف المواد الخام، كميات الإنتاج، نسب الهدر، وأرصدة المخزون في كل موقع
- حماية الإيرادات وضبط العمليات الحساسة عبر نظام صلاحيات وتفويض محكم
## الخلاصة
يثبت مشروع Chaderna أن بناء أنظمة نقاط البيع والضيافة الناجحة يتطلب **الجمع بين سلاسة وسرعة الواجهة التفاعلية، الدقة المحاسبية والمخزنية الصارمة، وأمان العمليات الميدانية**.',
                ],
            ],
        ];
    }

}
