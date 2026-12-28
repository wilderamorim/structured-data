Gerado das regras do perfil `loyalty-program`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/loyalty-program), conferida em 28/12/2026.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | **Obrigatória** | Nome | Texto |
| `description` | **Obrigatória** | Texto sobre o item | Texto ou `TextObject` |
| `hasTiers` | **Obrigatória** | Os níveis do programa | `MemberProgramTier` |
| `url` | Recomendada | Endereço da página | URL absoluta |

::: details Dentro de `hasTiers`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | **Obrigatória** | Nome | Texto |
| `hasTierBenefit` | **Obrigatória** | O que o nível dá aos membros | Um destes: `TierBenefitLoyaltyPoints`, `TierBenefitLoyaltyPrice` |
| `hasTierRequirement` | Recomendada | O que é preciso para entrar no nível | `CreditCard`, `MonetaryAmount`, texto ou `UnitPriceSpecification` |
| `url` | Recomendada | Endereço da página | URL absoluta |
| `membershipPointsEarned` | Recomendada quando `hasTierBenefit` é `TierBenefitLoyaltyPoints` ou `tierbenefitloyaltypoints` | Pontos que o membro ganha | Número ou `QuantitativeValue` |

:::
