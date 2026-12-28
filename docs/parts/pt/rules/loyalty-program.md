Gerado das regras do perfil `loyalty-program`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/loyalty-program), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | **Obrigatória** |  |
| `description` | Texto sobre o item | **Obrigatória** |  |
| `hasTiers` | Os níveis do programa | **Obrigatória** |  |
| `url` | Endereço da página | Recomendada | URL absoluta |

::: details Dentro de `hasTiers`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | **Obrigatória** |  |
| `hasTierBenefit` | O que o nível dá aos membros | **Obrigatória** | Um destes: `TierBenefitLoyaltyPoints`, `TierBenefitLoyaltyPrice` |
| `hasTierRequirement` | O que é preciso para entrar no nível | Recomendada |  |
| `url` | Endereço da página | Recomendada | URL absoluta |
| `membershipPointsEarned` | Pontos que o membro ganha | Recomendada quando `hasTierBenefit` é `TierBenefitLoyaltyPoints` |  |

:::
