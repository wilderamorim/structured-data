Gerado das regras do perfil `merchant-listing`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/merchant-listing), conferida em 28/12/2026.

- Pelo menos uma destas é recomendada: `gtin`, `gtin8`, `gtin12`, `gtin13`, `gtin14` ou `isbn`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | **Obrigatória** | Nome | Texto |
| `image` | **Obrigatória** | Endereço da imagem, ou um nó de imagem | URL absoluta |
| `offers` | **Obrigatória** | Preço e disponibilidade | `Demand` ou `Offer` |
| `aggregateRating` | Recomendada | Média das avaliações da página | `AggregateRating` |
| `audience` | Recomendada | Para quem é o produto | `Audience` |
| `brand.name` | Recomendada | Nome | Texto |
| `category` | Recomendada | Categoria sua ou da taxonomia do Google | `CategoryCode`, `PhysicalActivityCategory`, texto, `Thing` ou URL |
| `color` | Recomendada | Cor | Texto |
| `description` | Recomendada | Texto sobre o item | Texto ou `TextObject` |
| `hasAdultConsideration` | Recomendada | Marca um produto adulto | `AdultOrientedEnumeration` |
| `hasCertification` | Recomendada | Certificações, como etiqueta de energia | `Certification` |
| `inProductGroupWithID` | Recomendada | Id do grupo de variantes | Texto |
| `isVariantOf` | Recomendada | O grupo a que o produto pertence | `ProductGroup` ou `ProductModel` |
| `material` | Recomendada | Material | `Product`, texto ou URL |
| `mpn` | Recomendada | Código dado pelo fabricante | Texto |
| `pattern` | Recomendada | Estampa, como listrado | `DefinedTerm` ou texto |
| `review` | Recomendada | Avaliações exibidas na página | `Review` |
| `size` | Recomendada | Tamanho | `DefinedTerm`, `QuantitativeValue`, `SizeSpecification` ou texto |
| `sku` | Recomendada | Código do produto na sua loja | Sem espaços |
| `subjectOf` | Recomendada | Modelo 3D do produto | `CreativeWork` ou `Event` |
| `gtin` | Pelo menos uma recomendada, veja acima | Número do código de barras, de qualquer tamanho | Texto ou URL |
| `gtin8` | Pelo menos uma recomendada, veja acima | Código de barras de 8 dígitos | Texto |
| `gtin12` | Pelo menos uma recomendada, veja acima | Código de barras de 12 dígitos (UPC) | Texto |
| `gtin13` | Pelo menos uma recomendada, veja acima | Código de barras de 13 dígitos (EAN) | Texto |
| `gtin14` | Pelo menos uma recomendada, veja acima | Código de barras de 14 dígitos | Texto |
| `isbn` | Pelo menos uma recomendada, veja acima | ISBN | Texto |

::: details Dentro de `offers`, quando é `Offer`

- Pelo menos uma destas é **obrigatória**: `shippingDetails.shippingRate.value` ou `shippingDetails.shippingRate.maxValue`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `availability` | Recomendada | Se pode ser comprado agora | Um destes: `BackOrder`, `Discontinued`, `InStock`, `InStoreOnly`, `LimitedAvailability`, `OnlineOnly`, `OutOfStock`, `PreOrder`, `PreSale`, `SoldOut` |
| `hasMerchantReturnPolicy` | Recomendada | Política de devolução | `MerchantReturnPolicy` |
| `itemCondition` | Recomendada | Novo, usado ou recondicionado | Um destes: `NewCondition`, `RefurbishedCondition`, `UsedCondition` |
| `priceValidUntil` | Recomendada | Último dia do preço | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `shippingDetails` | Recomendada | Como esta oferta é enviada | `OfferShippingDetails` |
| `url` | Recomendada | Endereço da página | URL absoluta |
| `validFrom` | Recomendada | Primeiro dia de validade | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `validThrough` | Recomendada | Último dia de validade | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `price` | **Obrigatória** quando nenhuma `priceSpecification` traz o preço sem `priceType` ou nível de fidelidade | Preço | Maior que 0 |
| `priceCurrency` | **Obrigatória** quando `price` é informada | Moeda do preço | Código da moeda com três letras, como `BRL` |
| `priceSpecification.validFrom` | Opcional | Primeiro dia de validade | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `priceSpecification.validThrough` | Opcional | Último dia de validade | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `priceSpecification.price` | **Obrigatória** quando `membershipPointsEarned` não é informada | Preço | Maior que 0 |
| `priceSpecification.priceCurrency` | **Obrigatória** quando `price` é informada | Moeda do preço | Código da moeda com três letras, como `BRL` |
| `priceSpecification.priceType` | Opcional | Tipo de preço, como o de antes da promoção | Um destes: `StrikethroughPrice`, `ListPrice` |
| `priceSpecification.validForMemberTier` | **Obrigatória** quando `membershipPointsEarned` é informada | Nível de fidelidade a que se aplica | `MemberProgramTier` |
| `priceSpecification.referenceQuantity.value` | **Obrigatória** | O valor | Verdadeiro ou falso, número, `QualitativeValue`, `StructuredValue` ou texto |
| `priceSpecification.referenceQuantity.unitCode` | **Obrigatória** | Unidade do valor | Texto ou URL |
| `priceSpecification.referenceQuantity.valueReference` | Recomendada | Unidade usada para comparar o preço | `DefinedTerm`, `Enumeration`, `MeasurementTypeEnumeration`, `PropertyValue`, `QualitativeValue`, `QuantitativeValue`, `StructuredValue` ou texto |
| `priceSpecification.referenceQuantity.valueReference.value` | **Obrigatória** | O valor | Verdadeiro ou falso, número, `QualitativeValue`, `StructuredValue` ou texto |
| `priceSpecification.referenceQuantity.valueReference.unitCode` | **Obrigatória** | Unidade do valor | Texto ou URL |
| `hasMerchantReturnPolicy.applicableCountry` | **Obrigatória** | Países em que a política vale | Código do país com duas letras, como `BR` |
| `hasMerchantReturnPolicy.returnPolicyCategory` | **Obrigatória** | Se aceita devolução e por quanto tempo | Um destes: `MerchantReturnFiniteReturnWindow`, `MerchantReturnNotPermitted`, `MerchantReturnUnlimitedWindow` |
| `hasMerchantReturnPolicy.itemCondition` | Opcional | Novo, usado ou recondicionado | Um destes: `DamagedCondition`, `NewCondition`, `RefurbishedCondition`, `UsedCondition` |
| `hasMerchantReturnPolicy.returnMethod` | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `merchantreturnfinitereturnwindow` ou `MerchantReturnUnlimitedWindow` ou `merchantreturnunlimitedwindow` | Pelo correio, na loja ou em quiosque | Um destes: `ReturnAtKiosk`, `ReturnByMail`, `ReturnInStore` |
| `hasMerchantReturnPolicy.returnFees` | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `merchantreturnfinitereturnwindow` ou `MerchantReturnUnlimitedWindow` ou `merchantreturnunlimitedwindow` | Quem paga a devolução | Um destes: `FreeReturn`, `ReturnFeesCustomerResponsibility`, `ReturnShippingFees` |
| `hasMerchantReturnPolicy.refundType` | Opcional | Reembolso, crédito ou troca | Um destes: `ExchangeRefund`, `FullRefund`, `StoreCreditRefund` |
| `hasMerchantReturnPolicy.returnLabelSource` | Opcional | De onde vem a etiqueta de devolução | Um destes: `ReturnLabelCustomerResponsibility`, `ReturnLabelDownloadAndPrint`, `ReturnLabelInBox` |
| `hasMerchantReturnPolicy.customerRemorseReturnFees` | Opcional | Quem paga quando o cliente se arrepende | Um destes: `FreeReturn`, `ReturnFeesCustomerResponsibility`, `ReturnShippingFees` |
| `hasMerchantReturnPolicy.customerRemorseReturnLabelSource` | Opcional | De onde vem a etiqueta nesse caso | Um destes: `ReturnLabelCustomerResponsibility`, `ReturnLabelDownloadAndPrint`, `ReturnLabelInBox` |
| `hasMerchantReturnPolicy.itemDefectReturnFees` | Opcional | Quem paga quando o produto tem defeito | Um destes: `FreeReturn`, `ReturnFeesCustomerResponsibility`, `ReturnShippingFees` |
| `hasMerchantReturnPolicy.itemDefectReturnLabelSource` | Opcional | De onde vem a etiqueta nesse caso | Um destes: `ReturnLabelCustomerResponsibility`, `ReturnLabelDownloadAndPrint`, `ReturnLabelInBox` |
| `hasMerchantReturnPolicy.returnPolicySeasonalOverride.returnPolicyCategory` | Opcional | Se aceita devolução e por quanto tempo | Um destes: `MerchantReturnFiniteReturnWindow`, `MerchantReturnNotPermitted`, `MerchantReturnUnlimitedWindow` |
| `hasMerchantReturnPolicy.merchantReturnDays` | **Obrigatória** quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `merchantreturnfinitereturnwindow` | Dias para devolver o produto | Data, data com hora ou número inteiro |
| `hasMerchantReturnPolicy.returnShippingFeesAmount` | **Obrigatória** quando `returnFees` é `ReturnShippingFees` ou `returnshippingfees`<br>**Não permitida** quando `returnFees` não é informada<br>**Não permitida** quando `returnFees` é `FreeReturn` ou `freereturn` ou `ReturnFeesCustomerResponsibility` ou `returnfeescustomerresponsibility` | Frete que o cliente paga | `MonetaryAmount` |
| `hasMerchantReturnPolicy.customerRemorseReturnShippingFeesAmount` | **Obrigatória** quando `customerRemorseReturnFees` é `ReturnShippingFees` ou `returnshippingfees`<br>**Não permitida** quando `customerRemorseReturnFees` não é informada<br>**Não permitida** quando `customerRemorseReturnFees` é `FreeReturn` ou `freereturn` ou `ReturnFeesCustomerResponsibility` ou `returnfeescustomerresponsibility` | Frete cobrado nesse caso | `MonetaryAmount` |
| `hasMerchantReturnPolicy.itemDefectReturnShippingFeesAmount` | **Obrigatória** quando `itemDefectReturnFees` é `ReturnShippingFees` ou `returnshippingfees`<br>**Não permitida** quando `itemDefectReturnFees` não é informada<br>**Não permitida** quando `itemDefectReturnFees` é `FreeReturn` ou `freereturn` ou `ReturnFeesCustomerResponsibility` ou `returnfeescustomerresponsibility` | Frete cobrado nesse caso | `MonetaryAmount` |
| `shippingDetails.deliveryTime` | **Obrigatória** quando `hasShippingService` não é informada | Quanto tempo leva a entrega | `ShippingDeliveryTime` |
| `shippingDetails.shippingDestination` | **Obrigatória** quando `hasShippingService` não é informada | Onde é entregue | `DefinedRegion` |
| `shippingDetails.shippingRate` | **Obrigatória** quando `hasShippingService` não é informada | Custo do frete | `MonetaryAmount` ou `ShippingRateSettings` |
| `shippingDetails.deliveryTime.handlingTime` | Recomendada | Tempo para preparar o pacote | `QuantitativeValue` ou `ServicePeriod` |
| `shippingDetails.deliveryTime.transitTime` | Recomendada | Tempo de transporte | `QuantitativeValue` ou `ServicePeriod` |
| `shippingDetails.deliveryTime.handlingTime.minValue` | **Obrigatória** | Valor mínimo | Número inteiro, zero ou mais |
| `shippingDetails.deliveryTime.handlingTime.maxValue` | **Obrigatória** | Valor máximo | Número inteiro, zero ou mais |
| `shippingDetails.deliveryTime.handlingTime.unitCode` | **Obrigatória** | Unidade do valor | Um destes: `DAY`, `d` |
| `shippingDetails.deliveryTime.transitTime.minValue` | **Obrigatória** | Valor mínimo | Número inteiro, zero ou mais |
| `shippingDetails.deliveryTime.transitTime.maxValue` | **Obrigatória** | Valor máximo | Número inteiro, zero ou mais |
| `shippingDetails.deliveryTime.transitTime.unitCode` | **Obrigatória** | Unidade do valor | Um destes: `DAY`, `d` |
| `shippingDetails.shippingDestination.addressCountry` | **Obrigatória** | País | Código do país com duas letras, como `BR` |
| `shippingDetails.shippingDestination.postalCode` | **Não permitida** quando `addressRegion` é informada | CEP | Texto |
| `shippingDetails.shippingRate.currency` | **Obrigatória** | Moeda | Texto |
| `shippingDetails.shippingRate.value` | **Pelo menos uma**, veja acima | O valor | Verdadeiro ou falso, número, `QualitativeValue`, `StructuredValue` ou texto |
| `shippingDetails.shippingRate.maxValue` | **Pelo menos uma**, veja acima | Valor máximo | Número |

:::

::: details Dentro de `offers`, quando é `AggregateOffer`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `price` | **Obrigatória** | Preço | Número ou texto |
| `priceCurrency` | **Obrigatória** | Moeda do preço | Texto |
| `@type` | Opcional | O tipo do schema.org | Só `Offer` |

:::

::: details Dentro de `review`

- Pelo menos uma destas é **obrigatória**: `reviewRating`, `positiveNotes` ou `negativeNotes`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `author` | **Obrigatória** | Quem escreveu | `Organization` ou `Person` |
| `datePublished` | Recomendada | Quando foi publicado | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `reviewRating` | **Pelo menos uma**, veja acima | A nota dada | `Rating` |
| `positiveNotes` | **Pelo menos uma**, veja acima | Pontos a favor, numa avaliação editorial | `ItemList`, `ListItem`, texto ou `WebContent` |
| `negativeNotes` | **Pelo menos uma**, veja acima | Pontos contra, numa avaliação editorial | `ItemList`, `ListItem`, texto ou `WebContent` |
| `author.name` | **Obrigatória** | Nome | Menos de 100 caracteres |
| `negativeNotes.itemListElement` | **Obrigatória** | Os itens, em ordem | Pelo menos 2 itens quando `positiveNotes` não é informada |
| `positiveNotes.itemListElement` | **Obrigatória** | Os itens, em ordem | Pelo menos 2 itens quando `negativeNotes` não é informada |
| `reviewRating.ratingValue` | **Obrigatória** | A nota | Número ou texto |
| `reviewRating.bestRating` | Recomendada | Nota máxima da escala, 5 quando não informada | Número ou texto |
| `reviewRating.worstRating` | Recomendada | Nota mínima da escala, 1 quando não informada | Número ou texto |
| `positiveNotes.itemListElement.name` | **Obrigatória** | Texto do item | Texto |
| `positiveNotes.itemListElement.position` | Recomendada | Posição na lista, começando em 1 | Número inteiro ou texto |
| `negativeNotes.itemListElement.name` | **Obrigatória** | Texto do item | Texto |
| `negativeNotes.itemListElement.position` | Recomendada | Posição na lista, começando em 1 | Número inteiro ou texto |

:::

::: details Dentro de `aggregateRating`

- Pelo menos uma destas é **obrigatória**: `ratingCount` ou `reviewCount`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `ratingValue` | **Obrigatória** | A nota | Número ou texto |
| `bestRating` | Recomendada | Nota máxima da escala, 5 quando não informada | Número ou texto |
| `worstRating` | Recomendada | Nota mínima da escala, 1 quando não informada | Número ou texto |
| `ratingCount` | **Pelo menos uma**, veja acima | Quantas notas existem | Número inteiro |
| `reviewCount` | **Pelo menos uma**, veja acima | Quantas avaliações escritas existem | Número inteiro |

:::

::: details Dentro de `brand`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | **Obrigatória** | Nome | Texto |

:::

::: details Dentro de `audience`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `suggestedGender` | Recomendada | Gênero a que o produto se destina | `GenderType` ou texto |

:::

::: details Dentro de `size`

Texto simples também é aceito. Quando é um nó:

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | Recomendada | Nome | Texto |
| `sizeGroup` | Recomendada | Grupo de tamanho, como plus size | `SizeGroupEnumeration` ou texto |
| `sizeSystem` | Recomendada | Sistema de tamanhos de um país | `SizeSystemEnumeration` ou texto |

:::

::: details Dentro de `hasCertification`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `issuedBy` | **Obrigatória** | Quem emitiu | `Organization` |
| `name` | **Obrigatória** | Nome | Texto |
| `certificationIdentification` | Recomendada | Código da certificação | `DefinedTerm` ou texto |
| `certificationRating` | Recomendada | Nota dada pela certificação | `Rating` |
| `certificationRating.bestRating` | **Obrigatória** quando `name` é `eprel` e `certificationIdentification` não é informada | Nota máxima da escala, 5 quando não informada | Número ou texto |
| `certificationRating.worstRating` | **Obrigatória** quando `name` é `eprel` e `certificationIdentification` não é informada | Nota mínima da escala, 1 quando não informada | Número ou texto |
| `issuedBy.name` | **Obrigatória** | Nome | Texto |
| `certificationRating.ratingValue` | **Obrigatória** | A nota | Número ou texto |

:::

::: details Dentro de `subjectOf`, quando é `3DModel`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `encoding` | **Obrigatória** | O arquivo 3D | `MediaObject` |
| `encoding.contentUrl` | **Obrigatória** | Endereço do próprio arquivo | URL absoluta |

:::
