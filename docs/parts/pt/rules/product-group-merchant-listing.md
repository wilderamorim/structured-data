Gerado das regras do perfil `product-group-merchant-listing`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/product-variants), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | **Obrigatória** |  |
| `aggregateRating` | Média das avaliações da página | Recomendada |  |
| `brand` | Marca | Recomendada |  |
| `description` | Texto sobre o item | Recomendada |  |
| `hasAdultConsideration` | Marca um produto adulto | Recomendada |  |
| `hasVariant` | As variantes do produto | Recomendada |  |
| `review` | Avaliações exibidas na página | Recomendada |  |
| `variesBy` | O que muda entre as variantes | Recomendada | Um destes: `color`, `size`, `suggestedAge`, `suggestedGender`, `material`, `pattern` |
| `productGroupID` | Seu código para o grupo inteiro | Recomendada: esta ou `hasVariant.inProductGroupWithID` |  |
| `hasVariant.inProductGroupWithID` | Id do grupo de variantes | Recomendada: esta ou `productGroupID` |  |

::: details Dentro de `brand`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | Recomendada |  |

:::

::: details Dentro de `aggregateRating`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `ratingValue` | A nota | **Obrigatória** |  |
| `bestRating` | Nota máxima da escala, 5 quando não informada | Recomendada |  |
| `worstRating` | Nota mínima da escala, 1 quando não informada | Recomendada |  |
| `ratingCount` | Quantas notas existem | **Obrigatória**: esta ou `reviewCount` |  |
| `reviewCount` | Quantas avaliações escritas existem | **Obrigatória**: esta ou `ratingCount` |  |

:::

::: details Dentro de `review`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `author` | Quem escreveu | **Obrigatória** |  |
| `datePublished` | Quando foi publicado | Recomendada | Data ISO 8601 completa |
| `reviewRating` | A nota dada | **Obrigatória**: esta ou `positiveNotes`, `negativeNotes` |  |
| `positiveNotes` | Pontos a favor, numa avaliação editorial | **Obrigatória**: esta ou `reviewRating`, `negativeNotes` |  |
| `negativeNotes` | Pontos contra, numa avaliação editorial | **Obrigatória**: esta ou `reviewRating`, `positiveNotes` |  |
| `author.name` | Nome | **Obrigatória** | Menos de 100 caracteres |
| `negativeNotes.itemListElement` | Os itens, em ordem | **Obrigatória** | Pelo menos 2 itens quando `positiveNotes` não é informada |
| `positiveNotes.itemListElement` | Os itens, em ordem | **Obrigatória** | Pelo menos 2 itens quando `negativeNotes` não é informada |
| `reviewRating.ratingValue` | A nota | **Obrigatória** |  |
| `reviewRating.bestRating` | Nota máxima da escala, 5 quando não informada | Recomendada |  |
| `reviewRating.worstRating` | Nota mínima da escala, 1 quando não informada | Recomendada |  |
| `positiveNotes.itemListElement.name` | Texto do item | **Obrigatória** |  |
| `positiveNotes.itemListElement.position` | Posição na lista, começando em 1 | Recomendada |  |
| `negativeNotes.itemListElement.name` | Texto do item | **Obrigatória** |  |
| `negativeNotes.itemListElement.position` | Posição na lista, começando em 1 | Recomendada |  |

:::

::: details Dentro de `hasVariant`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | **Obrigatória**: esta ou `url` |  |
| `url` | Endereço da página | **Obrigatória**: esta ou `name` | URL absoluta |
| `sku` | Código do produto na sua loja | Recomendada: esta ou `gtin`, `gtin8`, `gtin12`, `gtin13`, `gtin14` quando `name` é informada | Sem espaços |
| `offers` | Preço e disponibilidade | Recomendada quando `name` é informada<br>**Obrigatória** quando `name` é informada |  |
| `gtin` | Número do código de barras, de qualquer tamanho | Recomendada: esta ou `sku`, `gtin8`, `gtin12`, `gtin13`, `gtin14` quando `name` é informada |  |
| `gtin8` | Código de barras de 8 dígitos | Recomendada: esta ou `sku`, `gtin`, `gtin12`, `gtin13`, `gtin14` quando `name` é informada |  |
| `gtin12` | Código de barras de 12 dígitos (UPC) | Recomendada: esta ou `sku`, `gtin`, `gtin8`, `gtin13`, `gtin14` quando `name` é informada |  |
| `gtin13` | Código de barras de 13 dígitos (EAN) | Recomendada: esta ou `sku`, `gtin`, `gtin8`, `gtin12`, `gtin14` quando `name` é informada |  |
| `gtin14` | Código de barras de 14 dígitos | Recomendada: esta ou `sku`, `gtin`, `gtin8`, `gtin12`, `gtin13` quando `name` é informada |  |
| `image` | Endereço da imagem, ou um nó de imagem | **Obrigatória** quando `name` é informada | URL absoluta |
| `brand.name` | Nome | **Obrigatória** |  |
| `audience.suggestedGender` | Gênero a que o produto se destina | Recomendada |  |
| `size` | Tamanho | Opcional | Texto simples também é aceito |
| `size.name` | Nome | Recomendada |  |
| `size.sizeGroup` | Grupo de tamanho, como plus size | Recomendada |  |
| `size.sizeSystem` | Sistema de tamanhos de um país | Recomendada |  |
| `hasCertification.issuedBy` | Quem emitiu | **Obrigatória** |  |
| `hasCertification.name` | Nome | **Obrigatória** |  |
| `hasCertification.certificationIdentification` | Código da certificação | Recomendada |  |
| `hasCertification.certificationRating` | Nota dada pela certificação | Recomendada |  |
| `hasCertification.issuedBy.name` | Nome | **Obrigatória** |  |
| `hasCertification.certificationRating.ratingValue` | A nota | **Obrigatória** |  |
| `subjectOf.encoding` | O arquivo 3D | **Obrigatória** |  |
| `subjectOf.encoding.contentUrl` | Endereço do próprio arquivo | **Obrigatória** | URL absoluta |

:::

::: details Dentro de `hasVariant.offers`, quando é `Offer`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `availability` | Se pode ser comprado agora | Recomendada | Um destes: `BackOrder`, `Discontinued`, `InStock`, `InStoreOnly`, `LimitedAvailability`, `OnlineOnly`, `OutOfStock`, `PreOrder`, `PreSale`, `SoldOut` |
| `hasMerchantReturnPolicy` | Política de devolução | Recomendada |  |
| `itemCondition` | Novo, usado ou recondicionado | Recomendada | Um destes: `NewCondition`, `RefurbishedCondition`, `UsedCondition` |
| `priceValidUntil` | Último dia do preço | Recomendada | Data ISO 8601 completa |
| `shippingDetails` | Como esta oferta é enviada | Recomendada |  |
| `url` | Endereço da página | Recomendada | URL absoluta |
| `validFrom` | Primeiro dia de validade | Recomendada | Data ISO 8601 completa |
| `validThrough` | Último dia de validade | Recomendada | Data ISO 8601 completa |
| `price` | Preço | **Obrigatória** quando nenhuma `priceSpecification` traz o preço sem `priceType` ou nível de fidelidade | Maior que 0 |
| `priceCurrency` | Moeda do preço | **Obrigatória** quando `price` é informada | Código da moeda com três letras, como `BRL` |
| `priceSpecification.validFrom` | Primeiro dia de validade | Opcional | Data ISO 8601 completa |
| `priceSpecification.validThrough` | Último dia de validade | Opcional | Data ISO 8601 completa |
| `priceSpecification.price` | Preço | **Obrigatória** quando `membershipPointsEarned` não é informada | Maior que 0 |
| `priceSpecification.priceCurrency` | Moeda do preço | **Obrigatória** quando `price` é informada | Código da moeda com três letras, como `BRL` |
| `priceSpecification.priceType` | Tipo de preço, como o de antes da promoção | Opcional | Um destes: `StrikethroughPrice`, `ListPrice` |
| `priceSpecification.validForMemberTier` | Nível de fidelidade a que se aplica | **Obrigatória** quando `membershipPointsEarned` é informada |  |
| `priceSpecification.referenceQuantity.value` | O valor | **Obrigatória** |  |
| `priceSpecification.referenceQuantity.unitCode` | Unidade do valor | **Obrigatória** |  |
| `priceSpecification.referenceQuantity.valueReference` | Unidade usada para comparar o preço | Recomendada |  |
| `priceSpecification.referenceQuantity.valueReference.value` | O valor | **Obrigatória** |  |
| `priceSpecification.referenceQuantity.valueReference.unitCode` | Unidade do valor | **Obrigatória** |  |
| `hasMerchantReturnPolicy.applicableCountry` | Países em que a política vale | **Obrigatória** | Código do país com duas letras, como `BR` |
| `hasMerchantReturnPolicy.returnPolicyCategory` | Se aceita devolução e por quanto tempo | **Obrigatória** | Um destes: `MerchantReturnFiniteReturnWindow`, `MerchantReturnNotPermitted`, `MerchantReturnUnlimitedWindow` |
| `hasMerchantReturnPolicy.itemCondition` | Novo, usado ou recondicionado | Opcional | Um destes: `DamagedCondition`, `NewCondition`, `RefurbishedCondition`, `UsedCondition` |
| `hasMerchantReturnPolicy.returnMethod` | Pelo correio, na loja ou em quiosque | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `MerchantReturnUnlimitedWindow` | Um destes: `ReturnAtKiosk`, `ReturnByMail`, `ReturnInStore` |
| `hasMerchantReturnPolicy.returnFees` | Quem paga a devolução | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `MerchantReturnUnlimitedWindow` | Um destes: `FreeReturn`, `ReturnFeesCustomerResponsibility`, `ReturnShippingFees` |
| `hasMerchantReturnPolicy.refundType` | Reembolso, crédito ou troca | Opcional | Um destes: `ExchangeRefund`, `FullRefund`, `StoreCreditRefund` |
| `hasMerchantReturnPolicy.returnLabelSource` | De onde vem a etiqueta de devolução | Opcional | Um destes: `ReturnLabelCustomerResponsibility`, `ReturnLabelDownloadAndPrint`, `ReturnLabelInBox` |
| `hasMerchantReturnPolicy.customerRemorseReturnFees` | Quem paga quando o cliente se arrepende | Opcional | Um destes: `FreeReturn`, `ReturnFeesCustomerResponsibility`, `ReturnShippingFees` |
| `hasMerchantReturnPolicy.customerRemorseReturnLabelSource` | De onde vem a etiqueta nesse caso | Opcional | Um destes: `ReturnLabelCustomerResponsibility`, `ReturnLabelDownloadAndPrint`, `ReturnLabelInBox` |
| `hasMerchantReturnPolicy.itemDefectReturnFees` | Quem paga quando o produto tem defeito | Opcional | Um destes: `FreeReturn`, `ReturnFeesCustomerResponsibility`, `ReturnShippingFees` |
| `hasMerchantReturnPolicy.itemDefectReturnLabelSource` | De onde vem a etiqueta nesse caso | Opcional | Um destes: `ReturnLabelCustomerResponsibility`, `ReturnLabelDownloadAndPrint`, `ReturnLabelInBox` |
| `hasMerchantReturnPolicy.returnPolicySeasonalOverride.returnPolicyCategory` | Se aceita devolução e por quanto tempo | Opcional | Um destes: `MerchantReturnFiniteReturnWindow`, `MerchantReturnNotPermitted`, `MerchantReturnUnlimitedWindow` |
| `hasMerchantReturnPolicy.merchantReturnDays` | Dias para devolver o produto | **Obrigatória** quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` |  |
| `hasMerchantReturnPolicy.returnShippingFeesAmount` | Frete que o cliente paga | **Obrigatória** quando `returnFees` é `ReturnShippingFees`<br>**Não permitida** quando `returnFees` é `FreeReturn` ou `ReturnFeesCustomerResponsibility` |  |
| `hasMerchantReturnPolicy.customerRemorseReturnShippingFeesAmount` | Frete cobrado nesse caso | **Obrigatória** quando `customerRemorseReturnFees` é `ReturnShippingFees`<br>**Não permitida** quando `customerRemorseReturnFees` é `FreeReturn` ou `ReturnFeesCustomerResponsibility` |  |
| `hasMerchantReturnPolicy.itemDefectReturnShippingFeesAmount` | Frete cobrado nesse caso | **Obrigatória** quando `itemDefectReturnFees` é `ReturnShippingFees`<br>**Não permitida** quando `itemDefectReturnFees` é `FreeReturn` ou `ReturnFeesCustomerResponsibility` |  |
| `shippingDetails.deliveryTime` | Quanto tempo leva a entrega | **Obrigatória** quando `hasShippingService` não é informada |  |
| `shippingDetails.shippingDestination` | Onde é entregue | **Obrigatória** quando `hasShippingService` não é informada |  |
| `shippingDetails.shippingRate` | Custo do frete | **Obrigatória** quando `hasShippingService` não é informada |  |
| `shippingDetails.deliveryTime.handlingTime` | Tempo para preparar o pacote | Recomendada |  |
| `shippingDetails.deliveryTime.transitTime` | Tempo de transporte | Recomendada |  |
| `shippingDetails.deliveryTime.handlingTime.minValue` | Valor mínimo | **Obrigatória** |  |
| `shippingDetails.deliveryTime.handlingTime.maxValue` | Valor máximo | **Obrigatória** |  |
| `shippingDetails.deliveryTime.handlingTime.unitCode` | Unidade do valor | **Obrigatória** | Um destes: `DAY`, `d` |
| `shippingDetails.deliveryTime.transitTime.minValue` | Valor mínimo | **Obrigatória** |  |
| `shippingDetails.deliveryTime.transitTime.maxValue` | Valor máximo | **Obrigatória** |  |
| `shippingDetails.deliveryTime.transitTime.unitCode` | Unidade do valor | **Obrigatória** | Um destes: `DAY`, `d` |
| `shippingDetails.shippingDestination.addressCountry` | País | **Obrigatória** | Código do país com duas letras, como `BR` |
| `shippingDetails.shippingDestination.postalCode` | CEP | **Não permitida** quando `addressRegion` é informada |  |
| `shippingDetails.shippingRate.currency` | Moeda | **Obrigatória** |  |
| `shippingDetails.shippingRate.value` | O valor | **Obrigatória**: esta ou `maxValue` |  |
| `shippingDetails.shippingRate.maxValue` | Valor máximo | **Obrigatória**: esta ou `value` |  |

:::

::: details Dentro de `hasVariant.offers`, quando é `AggregateOffer`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `price` | Preço | **Obrigatória** |  |
| `priceCurrency` | Moeda do preço | **Obrigatória** |  |

:::

Dentro de `hasVariant.review`: as mesmas regras de `review`.

Dentro de `hasVariant.aggregateRating`: as mesmas regras de `aggregateRating`.
