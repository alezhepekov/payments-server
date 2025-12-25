CREATE TABLE public."payments"
(
  "uuid" character varying(36) NOT NULL,
  "amount" double precision NOT NULL,  
  "currency" character varying(3) NOT NULL,
  "status" character varying(32) NOT NULL,
  "created_at" timestamp without time zone DEFAULT (now())::timestamp without time zone, 
  CONSTRAINT "paymentsUUIDPK" PRIMARY KEY ("uuid")
)
WITH (
  OIDS=FALSE
);
ALTER TABLE public."payments"
  OWNER TO postgres;

CREATE INDEX "paymentsAmountIdx" ON public."payments" USING BTREE ("amount");
CREATE INDEX "paymentsCurrencyIdx" ON public."payments" USING BTREE ("currency");
CREATE INDEX "paymentsStatus" ON public."payments" USING BTREE ("status");
CREATE INDEX "paymentsCreated_at" ON public."payments" USING BTREE ("created_at");
