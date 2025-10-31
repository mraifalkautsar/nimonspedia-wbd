--
-- PostgreSQL database dump
--

\restrict YSrbCnCqiLEdfugIwnk09vrNiOgTd4FgPOZvEgjNp7qxQ8W4yPKqLy9VLZzmY3A

-- Dumped from database version 15.14 (Debian 15.14-1.pgdg13+1)
-- Dumped by pg_dump version 15.14 (Debian 15.14-1.pgdg13+1)

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: cart_items; Type: TABLE; Schema: public; Owner: nimons_user
--

CREATE TABLE public.cart_items (
    cart_item_id integer NOT NULL,
    buyer_id integer NOT NULL,
    product_id integer NOT NULL,
    quantity integer DEFAULT 1 NOT NULL,
    created_at timestamp without time zone DEFAULT now(),
    updated_at timestamp without time zone DEFAULT now()
);


ALTER TABLE public.cart_items OWNER TO nimons_user;

--
-- Name: cart_items_cart_item_id_seq; Type: SEQUENCE; Schema: public; Owner: nimons_user
--

CREATE SEQUENCE public.cart_items_cart_item_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.cart_items_cart_item_id_seq OWNER TO nimons_user;

--
-- Name: cart_items_cart_item_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: nimons_user
--

ALTER SEQUENCE public.cart_items_cart_item_id_seq OWNED BY public.cart_items.cart_item_id;


--
-- Name: categories; Type: TABLE; Schema: public; Owner: nimons_user
--

CREATE TABLE public.categories (
    category_id integer NOT NULL,
    name character varying(100) NOT NULL
);


ALTER TABLE public.categories OWNER TO nimons_user;

--
-- Name: categories_category_id_seq; Type: SEQUENCE; Schema: public; Owner: nimons_user
--

CREATE SEQUENCE public.categories_category_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.categories_category_id_seq OWNER TO nimons_user;

--
-- Name: categories_category_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: nimons_user
--

ALTER SEQUENCE public.categories_category_id_seq OWNED BY public.categories.category_id;


--
-- Name: category_item; Type: TABLE; Schema: public; Owner: nimons_user
--

CREATE TABLE public.category_item (
    category_id integer NOT NULL,
    product_id integer NOT NULL
);


ALTER TABLE public.category_item OWNER TO nimons_user;

--
-- Name: order_items; Type: TABLE; Schema: public; Owner: nimons_user
--

CREATE TABLE public.order_items (
    order_item_id integer NOT NULL,
    order_id integer NOT NULL,
    product_id integer,
    quantity integer NOT NULL,
    price_at_order bigint NOT NULL,
    subtotal bigint NOT NULL
);


ALTER TABLE public.order_items OWNER TO nimons_user;

--
-- Name: order_items_order_item_id_seq; Type: SEQUENCE; Schema: public; Owner: nimons_user
--

CREATE SEQUENCE public.order_items_order_item_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.order_items_order_item_id_seq OWNER TO nimons_user;

--
-- Name: order_items_order_item_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: nimons_user
--

ALTER SEQUENCE public.order_items_order_item_id_seq OWNED BY public.order_items.order_item_id;


--
-- Name: orders; Type: TABLE; Schema: public; Owner: nimons_user
--

CREATE TABLE public.orders (
    order_id integer NOT NULL,
    buyer_id integer,
    store_id integer,
    total_price bigint NOT NULL,
    shipping_address text NOT NULL,
    status text DEFAULT 'waiting_approval'::text NOT NULL,
    reject_reason text,
    confirmed_at timestamp without time zone,
    delivery_time timestamp without time zone,
    received_at timestamp without time zone,
    created_at timestamp without time zone DEFAULT now(),
    CONSTRAINT orders_status_check CHECK ((status = ANY (ARRAY['waiting_approval'::text, 'approved'::text, 'rejected'::text, 'on_delivery'::text, 'received'::text])))
);


ALTER TABLE public.orders OWNER TO nimons_user;

--
-- Name: orders_order_id_seq; Type: SEQUENCE; Schema: public; Owner: nimons_user
--

CREATE SEQUENCE public.orders_order_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.orders_order_id_seq OWNER TO nimons_user;

--
-- Name: orders_order_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: nimons_user
--

ALTER SEQUENCE public.orders_order_id_seq OWNED BY public.orders.order_id;


--
-- Name: products; Type: TABLE; Schema: public; Owner: nimons_user
--

CREATE TABLE public.products (
    product_id integer NOT NULL,
    store_id integer NOT NULL,
    product_name character varying(200) NOT NULL,
    description text,
    price bigint NOT NULL,
    stock integer DEFAULT 0,
    main_image_path text,
    created_at timestamp without time zone DEFAULT now(),
    updated_at timestamp without time zone DEFAULT now(),
    deleted_at timestamp without time zone
);


ALTER TABLE public.products OWNER TO nimons_user;

--
-- Name: products_product_id_seq; Type: SEQUENCE; Schema: public; Owner: nimons_user
--

CREATE SEQUENCE public.products_product_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.products_product_id_seq OWNER TO nimons_user;

--
-- Name: products_product_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: nimons_user
--

ALTER SEQUENCE public.products_product_id_seq OWNED BY public.products.product_id;


--
-- Name: stores; Type: TABLE; Schema: public; Owner: nimons_user
--

CREATE TABLE public.stores (
    store_id integer NOT NULL,
    user_id integer NOT NULL,
    store_name character varying(150) NOT NULL,
    store_description text,
    store_logo_path text,
    balance bigint DEFAULT 0,
    created_at timestamp without time zone DEFAULT now(),
    updated_at timestamp without time zone DEFAULT now()
);


ALTER TABLE public.stores OWNER TO nimons_user;

--
-- Name: stores_store_id_seq; Type: SEQUENCE; Schema: public; Owner: nimons_user
--

CREATE SEQUENCE public.stores_store_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.stores_store_id_seq OWNER TO nimons_user;

--
-- Name: stores_store_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: nimons_user
--

ALTER SEQUENCE public.stores_store_id_seq OWNED BY public.stores.store_id;


--
-- Name: users; Type: TABLE; Schema: public; Owner: nimons_user
--

CREATE TABLE public.users (
    user_id integer NOT NULL,
    email character varying(255) NOT NULL,
    password text NOT NULL,
    role text NOT NULL,
    name character varying(255) NOT NULL,
    address text,
    balance bigint DEFAULT 0,
    created_at timestamp without time zone DEFAULT now(),
    updated_at timestamp without time zone DEFAULT now(),
    CONSTRAINT users_role_check CHECK ((role = ANY (ARRAY['BUYER'::text, 'SELLER'::text])))
);


ALTER TABLE public.users OWNER TO nimons_user;

--
-- Name: users_user_id_seq; Type: SEQUENCE; Schema: public; Owner: nimons_user
--

CREATE SEQUENCE public.users_user_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.users_user_id_seq OWNER TO nimons_user;

--
-- Name: users_user_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: nimons_user
--

ALTER SEQUENCE public.users_user_id_seq OWNED BY public.users.user_id;


--
-- Name: cart_items cart_item_id; Type: DEFAULT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.cart_items ALTER COLUMN cart_item_id SET DEFAULT nextval('public.cart_items_cart_item_id_seq'::regclass);


--
-- Name: categories category_id; Type: DEFAULT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.categories ALTER COLUMN category_id SET DEFAULT nextval('public.categories_category_id_seq'::regclass);


--
-- Name: order_items order_item_id; Type: DEFAULT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.order_items ALTER COLUMN order_item_id SET DEFAULT nextval('public.order_items_order_item_id_seq'::regclass);


--
-- Name: orders order_id; Type: DEFAULT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.orders ALTER COLUMN order_id SET DEFAULT nextval('public.orders_order_id_seq'::regclass);


--
-- Name: products product_id; Type: DEFAULT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.products ALTER COLUMN product_id SET DEFAULT nextval('public.products_product_id_seq'::regclass);


--
-- Name: stores store_id; Type: DEFAULT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.stores ALTER COLUMN store_id SET DEFAULT nextval('public.stores_store_id_seq'::regclass);


--
-- Name: users user_id; Type: DEFAULT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.users ALTER COLUMN user_id SET DEFAULT nextval('public.users_user_id_seq'::regclass);


--
-- Data for Name: cart_items; Type: TABLE DATA; Schema: public; Owner: nimons_user
--

COPY public.cart_items (cart_item_id, buyer_id, product_id, quantity, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: categories; Type: TABLE DATA; Schema: public; Owner: nimons_user
--

COPY public.categories (category_id, name) FROM stdin;
1	Air Conditioners
2	All Appliances
3	All Electronics
4	All Home and Kitchen
5	All Pet Supplies
6	Amazon Fashion
7	Baby Fashion
8	Backpacks
9	Car Electronics
10	Casual Shoes
11	Clothing
12	Cycling
13	Diet and Nutrition
14	Dog supplies
15	Make-up
16	Shirts
17	Shoes
18	Sportswear
19	Televisions
20	Toys and Games
\.


--
-- Data for Name: category_item; Type: TABLE DATA; Schema: public; Owner: nimons_user
--

COPY public.category_item (category_id, product_id) FROM stdin;
1	1
1	2
1	3
1	4
1	5
1	6
1	7
1	8
1	9
1	10
1	11
1	12
1	13
1	14
1	15
1	16
1	17
1	18
1	19
1	20
2	21
2	22
2	23
2	24
2	25
2	26
2	27
2	28
2	29
2	30
2	31
2	32
2	33
2	34
2	35
2	36
2	37
2	38
2	39
2	40
3	41
3	42
3	43
3	44
3	45
3	46
3	47
3	48
3	49
3	50
3	51
3	52
3	53
3	54
3	55
3	56
3	57
3	58
3	59
3	60
4	61
4	62
4	63
4	64
4	65
4	66
4	67
4	68
4	69
4	70
4	71
4	72
4	73
4	74
4	75
4	76
4	77
4	78
4	79
4	80
5	81
5	82
5	83
5	84
5	85
5	86
5	87
5	88
5	89
5	90
5	91
5	92
5	93
5	94
5	95
5	96
5	97
5	98
5	99
5	100
6	101
6	102
6	103
6	104
6	105
6	106
6	107
6	108
6	109
6	110
6	111
6	112
6	113
6	114
6	115
6	116
6	117
6	118
6	119
6	120
7	121
7	122
7	123
7	124
7	125
7	126
7	127
7	128
7	129
7	130
7	131
7	132
7	133
7	134
7	135
7	136
7	137
7	138
7	139
7	140
8	141
8	142
8	143
8	144
8	145
8	146
8	147
8	148
8	149
8	150
8	151
8	152
8	153
8	154
8	155
8	156
8	157
8	158
8	159
8	160
9	161
9	162
9	163
9	164
9	165
9	166
9	167
9	168
9	169
9	170
9	171
9	172
9	173
9	174
9	175
9	176
9	177
9	178
9	179
9	180
10	181
10	182
10	183
10	184
10	185
10	186
10	187
10	188
10	189
10	190
10	191
10	192
10	193
10	194
10	195
10	196
10	197
10	198
10	199
10	200
11	201
11	202
11	203
11	204
11	205
11	206
11	207
11	208
11	209
11	210
11	211
11	212
11	213
11	214
11	215
11	216
11	217
11	218
11	219
11	220
12	221
12	222
12	223
12	224
12	225
12	226
12	227
12	228
12	229
12	230
12	231
12	232
12	233
12	234
12	235
12	236
12	237
12	238
12	239
12	240
13	241
13	242
13	243
13	244
13	245
13	246
13	247
13	248
13	249
13	250
13	251
13	252
13	253
13	254
13	255
13	256
13	257
13	258
13	259
13	260
14	261
14	262
14	263
14	264
14	265
14	266
14	267
14	268
14	269
14	270
14	271
14	272
14	273
14	274
14	275
14	276
14	277
14	278
14	279
14	280
15	281
15	282
15	283
15	284
15	285
15	286
15	287
15	288
15	289
15	290
15	291
15	292
15	293
15	294
15	295
15	296
15	297
15	298
15	299
15	300
16	301
16	302
16	303
16	304
16	305
16	306
16	307
16	308
16	309
16	310
16	311
16	312
16	313
16	314
16	315
16	316
16	317
16	318
16	319
16	320
17	321
17	322
17	323
17	324
17	325
17	326
17	327
17	328
17	329
17	330
17	331
17	332
17	333
17	334
17	335
17	336
17	337
17	338
17	339
17	340
18	341
18	342
18	343
18	344
18	345
18	346
18	347
18	348
18	349
18	350
18	351
18	352
18	353
18	354
18	355
18	356
18	357
18	358
18	359
18	360
19	361
19	362
19	363
19	364
19	365
19	366
19	367
19	368
19	369
19	370
19	371
19	372
19	373
19	374
19	375
19	376
19	377
19	378
19	379
19	380
20	381
20	382
20	383
20	384
20	385
20	386
20	387
20	388
20	389
20	390
20	391
20	392
20	393
20	394
20	395
20	396
20	397
20	398
20	399
20	400
\.


--
-- Data for Name: order_items; Type: TABLE DATA; Schema: public; Owner: nimons_user
--

COPY public.order_items (order_item_id, order_id, product_id, quantity, price_at_order, subtotal) FROM stdin;
\.


--
-- Data for Name: orders; Type: TABLE DATA; Schema: public; Owner: nimons_user
--

COPY public.orders (order_id, buyer_id, store_id, total_price, shipping_address, status, reject_reason, confirmed_at, delivery_time, received_at, created_at) FROM stdin;
\.


--
-- Data for Name: products; Type: TABLE DATA; Schema: public; Owner: nimons_user
--

COPY public.products (product_id, store_id, product_name, description, price, stock, main_image_path, created_at, updated_at, deleted_at) FROM stdin;
1	21	Lloyd 1.5 Ton 3 Star Inverter Split Ac (5 In 1 Convertible, Copper, Anti-Viral + Pm 2.5 Filter, 2023 Model, White, Gls18I3...	\N	100.000	10	public/uploads/images/Lloyd_1_5_Ton_3_Star_Inverter_Split_Ac__5_In_1_Convertible__Copper__Anti_Viral___Pm_2_5_Filter__2023_Model__White__Gls18I3___.jpg	2025-10-30 12:18:10.288721	2025-10-30 12:18:10.288721	\N
2	11	LG 1.5 Ton 5 Star AI DUAL Inverter Split AC (Copper, Super Convertible 6-in-1 Cooling, HD Filter with Anti-Virus Protectio...	\N	20.000	15	public/uploads/images/LG_1_5_Ton_5_Star_AI_DUAL_Inverter_Split_AC__Copper__Super_Convertible_6_in_1_Cooling__HD_Filter_with_Anti_Virus_Protectio___.jpg	2025-10-30 12:18:10.424361	2025-10-30 12:18:10.424361	\N
3	20	LG 1 Ton 4 Star Ai Dual Inverter Split Ac (Copper, Super Convertible 6-In-1 Cooling, Hd Filter With Anti Virus Protection,...	\N	100.000	20	public/uploads/images/LG_1_Ton_4_Star_Ai_Dual_Inverter_Split_Ac__Copper__Super_Convertible_6_In_1_Cooling__Hd_Filter_With_Anti_Virus_Protection____.jpg	2025-10-30 12:18:10.570923	2025-10-30 12:18:10.570923	\N
4	25	LG 1.5 Ton 3 Star AI DUAL Inverter Split AC (Copper, Super Convertible 6-in-1 Cooling, HD Filter with Anti-Virus Protectio...	\N	3.000.000	30	public/uploads/images/LG_1_5_Ton_3_Star_AI_DUAL_Inverter_Split_AC__Copper__Super_Convertible_6_in_1_Cooling__HD_Filter_with_Anti_Virus_Protectio___.jpg	2025-10-30 12:18:10.67837	2025-10-30 12:18:10.67837	\N
5	4	Carrier 1.5 Ton 3 Star Inverter Split AC (Copper,ESTER Dxi, 4-in-1 Flexicool Inverter, 2022 Model,R32,White)	\N	0	10	public/uploads/images/Carrier_1_5_Ton_3_Star_Inverter_Split_AC__Copper_ESTER_Dxi__4_in_1_Flexicool_Inverter__2022_Model_R32_White_.jpg	2025-10-30 12:18:11.83259	2025-10-30 12:18:11.83259	\N
6	30	Voltas 1.4 Ton 3 Star Inverter Split AC(Copper, Adjustable Cooling, Anti-dust Filter, 2023 Model, 173V Vectra Platina, White)	\N	10.000	10	public/uploads/images/Voltas_1_4_Ton_3_Star_Inverter_Split_AC_Copper__Adjustable_Cooling__Anti_dust_Filter__2023_Model__173V_Vectra_Platina__White_.jpg	2025-10-30 12:18:11.952043	2025-10-30 12:18:11.952043	\N
7	11	Lloyd 1.0 Ton 3 Star Inverter Split Ac (5 In 1 Convertible, Copper, Anti-Viral + Pm 2.5 Filter, 2023 Model, White With Chr...	\N	100.000	10	public/uploads/images/Lloyd_1_0_Ton_3_Star_Inverter_Split_Ac__5_In_1_Convertible__Copper__Anti_Viral___Pm_2_5_Filter__2023_Model__White_With_Chr___.jpg	2025-10-30 12:18:12.08553	2025-10-30 12:18:12.08553	\N
8	12	Lloyd 1.5 Ton 5 Star Inverter Split Ac (5 In 1 Convertible, Copper, Anti-Viral + Pm 2.5 Filter, 2023 Model, White With Chr...	\N	300.000	10	public/uploads/images/Lloyd_1_5_Ton_5_Star_Inverter_Split_Ac__5_In_1_Convertible__Copper__Anti_Viral___Pm_2_5_Filter__2023_Model__White_With_Chr___.jpg	2025-10-30 12:18:12.202549	2025-10-30 12:18:12.202549	\N
9	20	Carrier 1 Ton 3 Star AI Flexicool Inverter Split AC (Copper, Convertible 4-in-1 Cooling,Dual Filtration with HD & PM 2.5 F...	\N	500.000	10	public/uploads/images/Carrier_1_Ton_3_Star_AI_Flexicool_Inverter_Split_AC__Copper__Convertible_4_in_1_Cooling_Dual_Filtration_with_HD___PM_2_5_F___.jpg	2025-10-30 12:18:12.304485	2025-10-30 12:18:12.304485	\N
10	3	Voltas 1.5 Ton, 5 Star, Inverter Split AC(Copper, 4-in-1 Adjustable Mode, Anti-dust Filter, 2023 Model, 185V DAZJ, White)	\N	0	10	public/uploads/images/Voltas_1_5_Ton__5_Star__Inverter_Split_AC_Copper__4_in_1_Adjustable_Mode__Anti_dust_Filter__2023_Model__185V_DAZJ__White_.jpg	2025-10-30 12:18:12.410754	2025-10-30 12:18:12.410754	\N
11	26	Daikin 1 Ton 3 Star Inverter Split AC (Copper, PM 2.5 Filter, Triple Display, Dew Clean Technology, Coanda Airflow, 2023 M...	\N	0	0	public/uploads/images/Daikin_1_Ton_3_Star_Inverter_Split_AC__Copper__PM_2_5_Filter__Triple_Display__Dew_Clean_Technology__Coanda_Airflow__2023_M___.jpg	2025-10-30 12:18:12.522623	2025-10-30 12:18:12.522623	\N
12	26	Daikin 1.5 Ton 5 Star Inverter Split AC (Copper, PM 2.5 Filter, 2022 Model, MTKM50U, White)	\N	0	0	public/uploads/images/Daikin_1_5_Ton_5_Star_Inverter_Split_AC__Copper__PM_2_5_Filter__2022_Model__MTKM50U__White_.jpg	2025-10-30 12:18:12.636301	2025-10-30 12:18:12.636301	\N
13	6	Panasonic 1.5 Ton 5 Star Wi-Fi Inverter Smart Split AC (Copper Condenser, 7 in 1 Convertible with additional AI Mode, 4 Wa...	\N	0	0	public/uploads/images/Panasonic_1_5_Ton_5_Star_Wi_Fi_Inverter_Smart_Split_AC__Copper_Condenser__7_in_1_Convertible_with_additional_AI_Mode__4_Wa___.jpg	2025-10-30 12:18:12.757191	2025-10-30 12:18:12.757191	\N
14	18	Carrier 1.5 Ton 5 Star AI Flexicool Inverter Split AC (Copper, Convertible 6-in-1 Cooling,Dual Filtration with HD & PM 2.5...	\N	0	0	public/uploads/images/Carrier_1_5_Ton_5_Star_AI_Flexicool_Inverter_Split_AC__Copper__Convertible_6_in_1_Cooling_Dual_Filtration_with_HD___PM_2_5___.jpg	2025-10-30 12:18:12.887984	2025-10-30 12:18:12.887984	\N
15	29	Whirlpool 1.5 Ton 3 Star, Flexicool Inverter Split AC (Copper, Convertible 4-in-1 Cooling Mode, HD Filter 2023 Model, S3K1...	\N	0	0	public/uploads/images/Whirlpool_1_5_Ton_3_Star__Flexicool_Inverter_Split_AC__Copper__Convertible_4_in_1_Cooling_Mode__HD_Filter_2023_Model__S3K1___.jpg	2025-10-30 12:18:13.097497	2025-10-30 12:18:13.097497	\N
16	2	Samsung 1.5 Ton 3 Star Inverter Split AC (Copper, Convertible 5-in-1 Cooling Mode, Easy Filter Plus (Anti-Bacteria), 2023 ...	\N	0	0	public/uploads/images/Samsung_1_5_Ton_3_Star_Inverter_Split_AC__Copper__Convertible_5_in_1_Cooling_Mode__Easy_Filter_Plus__Anti_Bacteria___2023____.jpg	2025-10-30 12:18:13.304272	2025-10-30 12:18:13.304272	\N
17	30	Lloyd 1.0 Ton 5 Star Inverter Split Ac (5 In 1 Convertible, Copper, Anti-Viral + Pm 2.5 Filter, 2023 Model, White With Chr...	\N	0	0	public/uploads/images/Lloyd_1_0_Ton_5_Star_Inverter_Split_Ac__5_In_1_Convertible__Copper__Anti_Viral___Pm_2_5_Filter__2023_Model__White_With_Chr___.jpg	2025-10-30 12:18:13.441209	2025-10-30 12:18:13.441209	\N
18	10	Godrej 1.5 Ton 5 Star 5-In-1 Convertible, Inverter Split AC (100% Copper, Heavy Duty Cooling at 52°C, 2023 Model,AC 1.5T E...	\N	0	0	public/uploads/images/Godrej_1_5_Ton_5_Star_5_In_1_Convertible__Inverter_Split_AC__100__Copper__Heavy_Duty_Cooling_at_52__C__2023_Model_AC_1_5T_E___.jpg	2025-10-30 12:18:13.571216	2025-10-30 12:18:13.571216	\N
19	17	Godrej 1 Ton 3 Star Inverter Split Ac Model 2023 (100% Copper,5-In-1 Convertible, Ac 1T Ei 12Tinv3R32-Gwa Split, White)	\N	0	0	public/uploads/images/Godrej_1_Ton_3_Star_Inverter_Split_Ac_Model_2023__100__Copper_5_In_1_Convertible__Ac_1T_Ei_12Tinv3R32_Gwa_Split__White_.jpg	2025-10-30 12:18:13.717615	2025-10-30 12:18:13.717615	\N
20	24	Daikin 1.5 Ton 3 Star Inverter Split AC (Copper, PM 2.5 Filter, Triple Display, Dew Clean Technology, Coanda Airflow, MTKL...	\N	0	0	public/uploads/images/Daikin_1_5_Ton_3_Star_Inverter_Split_AC__Copper__PM_2_5_Filter__Triple_Display__Dew_Clean_Technology__Coanda_Airflow__MTKL___.jpg	2025-10-30 12:18:13.83928	2025-10-30 12:18:13.83928	\N
21	25	Pigeon by Stovekraft Amaze Plus Electric Kettle (14289) with Stainless Steel Body, 1.5 litre, used for boiling Water, maki...	\N	0	0	public/uploads/images/Pigeon_by_Stovekraft_Amaze_Plus_Electric_Kettle__14289__with_Stainless_Steel_Body__1_5_litre__used_for_boiling_Water__maki___.jpg	2025-10-30 12:18:14.026073	2025-10-30 12:18:14.026073	\N
22	10	Pigeon Polypropylene Mini Handy and Compact Chopper with 3 Blades for Effortlessly Chopping Vegetables and Fruits for Your...	\N	0	0	public/uploads/images/Pigeon_Polypropylene_Mini_Handy_and_Compact_Chopper_with_3_Blades_for_Effortlessly_Chopping_Vegetables_and_Fruits_for_Your___.jpg	2025-10-30 12:18:14.223425	2025-10-30 12:18:14.223425	\N
23	23	Glun Multipurpose Portable Electronic Digital Weighing Scale Weight Machine (10 Kg - with Back Light)	\N	0	0	public/uploads/images/Glun_Multipurpose_Portable_Electronic_Digital_Weighing_Scale_Weight_Machine__10_Kg___with_Back_Light_.jpg	2025-10-30 12:18:14.367668	2025-10-30 12:18:14.367668	\N
343	10	Sparx Mens Sx0500g Running Shoe	\N	0	0	public/uploads/images/Sparx_Mens_Sx0500g_Running_Shoe.jpg	2025-10-30 12:20:45.350243	2025-10-30 12:20:45.350243	\N
24	23	beatXP Kitchen Scale Multipurpose Portable Electronic Digital Weighing Scale | Weight Machine With Back light LCD Display...	\N	0	0	public/uploads/images/beatXP_Kitchen_Scale_Multipurpose_Portable_Electronic_Digital_Weighing_Scale___Weight_Machine_With_Back_light_LCD_Display___.jpg	2025-10-30 12:18:14.604108	2025-10-30 12:18:14.604108	\N
25	29	Bajaj DX-6 1000W Dry Iron with Advance Soleplate and Anti-bacterial German Coating Technology, White	\N	0	0	public/uploads/images/Bajaj_DX_6_1000W_Dry_Iron_with_Advance_Soleplate_and_Anti_bacterial_German_Coating_Technology__White.jpg	2025-10-30 12:18:14.737481	2025-10-30 12:18:14.737481	\N
26	25	Bajaj Frore 1200 mm Ceiling Fan (Brown)	\N	0	0	public/uploads/images/Bajaj_Frore_1200_mm_Ceiling_Fan__Brown_.jpg	2025-10-30 12:18:14.879424	2025-10-30 12:18:14.879424	\N
27	30	Kuber Industries Nylon Mesh Laundry Basket|Sturdy Material & Durable Handles|Netted Lightweight Laundry Bag (Assorted)	\N	0	0	public/uploads/images/Kuber_Industries_Nylon_Mesh_Laundry_Basket_Sturdy_Material___Durable_Handles_Netted_Lightweight_Laundry_Bag__Assorted_.jpg	2025-10-30 12:18:15.00368	2025-10-30 12:18:15.00368	\N
28	1	Prestige Electric Kettle PKOSS - 1500watts, Steel (1.5Ltr), Black	\N	0	0	public/uploads/images/Prestige_Electric_Kettle_PKOSS___1500watts__Steel__1_5Ltr___Black.jpg	2025-10-30 12:18:15.164957	2025-10-30 12:18:15.164957	\N
29	30	NutriPro Juicer Mixer Grinder - Smoothie Maker - 500 Watts (3 Jar, Silver)	\N	0	0	public/uploads/images/NutriPro_Juicer_Mixer_Grinder___Smoothie_Maker___500_Watts__3_Jar__Silver_.jpg	2025-10-30 12:18:15.31924	2025-10-30 12:18:15.31924	\N
30	10	Philips GC1905 1440-Watt Steam Iron with Spray (Blue)	\N	0	0	public/uploads/images/Philips_GC1905_1440_Watt_Steam_Iron_with_Spray__Blue_.jpg	2025-10-30 12:18:15.483692	2025-10-30 12:18:15.483692	\N
31	23	Lifelong LLMG23 Power Pro 500-Watt Mixer Grinder with 3 Jars (Liquidizing, Wet Grinding and Chutney Jar), Stainless Steel ...	\N	0	0	public/uploads/images/Lifelong_LLMG23_Power_Pro_500_Watt_Mixer_Grinder_with_3_Jars__Liquidizing__Wet_Grinding_and_Chutney_Jar___Stainless_Steel____.jpg	2025-10-30 12:18:15.629101	2025-10-30 12:18:15.629101	\N
32	13	Bajaj PX 97 Torque New 36L Personal Air Cooler for home with DuraMarine Pump (2-Yr Warranty), Turbo Fan Technology, Powerf...	\N	0	0	public/uploads/images/Bajaj_PX_97_Torque_New_36L_Personal_Air_Cooler_for_home_with_DuraMarine_Pump__2_Yr_Warranty___Turbo_Fan_Technology__Powerf___.jpg	2025-10-30 12:18:15.75211	2025-10-30 12:18:15.75211	\N
33	13	Bajaj Rex 500W Mixer Grinder with Nutri-Pro Feature, 3 Jars, White	\N	0	0	public/uploads/images/Bajaj_Rex_500W_Mixer_Grinder_with_Nutri_Pro_Feature__3_Jars__White.jpg	2025-10-30 12:18:15.870125	2025-10-30 12:18:15.870125	\N
34	1	USHA Armor AR1100WB 1100 W Dry Iron with Black Weilburger Soleplate (Purple)	\N	0	0	public/uploads/images/USHA_Armor_AR1100WB_1100_W_Dry_Iron_with_Black_Weilburger_Soleplate__Purple_.jpg	2025-10-30 12:18:16.047379	2025-10-30 12:18:16.047379	\N
35	23	Philips Viva Collection HD4928/01 2100-Watt Induction Cooktop with Feather Touch Sensor and Crystal Glass Plate (Black)	\N	0	0	public/uploads/images/Philips_Viva_Collection_HD4928_01_2100_Watt_Induction_Cooktop_with_Feather_Touch_Sensor_and_Crystal_Glass_Plate__Black_.jpg	2025-10-30 12:18:16.177349	2025-10-30 12:18:16.177349	\N
36	22	PrettyKrafts Laundry Basket for clothes with Lid & Handles, Toys Organiser, 75 Ltr Black & Grey	\N	0	0	public/uploads/images/PrettyKrafts_Laundry_Basket_for_clothes_with_Lid___Handles__Toys_Organiser__75_Ltr_Black___Grey.jpg	2025-10-30 12:18:17.353264	2025-10-30 12:18:17.353264	\N
37	24	Butterfly EKN 1.5-Litre Electric Kettle (Silver with Black)	\N	0	0	public/uploads/images/Butterfly_EKN_1_5_Litre_Electric_Kettle__Silver_with_Black_.jpg	2025-10-30 12:18:17.531093	2025-10-30 12:18:17.531093	\N
38	30	Pigeon by Stovekraft Cruise 1800 watt Induction Cooktop (Black)	\N	0	0	public/uploads/images/Pigeon_by_Stovekraft_Cruise_1800_watt_Induction_Cooktop__Black_.jpg	2025-10-30 12:18:17.641669	2025-10-30 12:18:17.641669	\N
39	12	Pigeon Healthifry Digital Air Fryer, 360° High Speed Air Circulation Technology 1200 W with Non-Stick 4.2 L Basket - Green	\N	0	0	public/uploads/images/Pigeon_Healthifry_Digital_Air_Fryer__360___High_Speed_Air_Circulation_Technology_1200_W_with_Non_Stick_4_2_L_Basket___Green.jpg	2025-10-30 12:18:17.811835	2025-10-30 12:18:17.811835	\N
40	4	Bajaj Majesty DX-11 1000W Dry Iron with Advance Soleplate and Anti-bacterial German Coating Technology, White and Blue	\N	0	0	public/uploads/images/Bajaj_Majesty_DX_11_1000W_Dry_Iron_with_Advance_Soleplate_and_Anti_bacterial_German_Coating_Technology__White_and_Blue.jpg	2025-10-30 12:18:18.069169	2025-10-30 12:18:18.069169	\N
41	12	Redmi 10 Power (Power Black, 8GB RAM, 128GB Storage)	\N	0	0	public/uploads/images/Redmi_10_Power__Power_Black__8GB_RAM__128GB_Storage_.jpg	2025-10-30 12:18:18.312323	2025-10-30 12:18:18.312323	\N
42	13	OnePlus Nord CE 2 Lite 5G (Blue Tide, 6GB RAM, 128GB Storage)	\N	0	0	public/uploads/images/OnePlus_Nord_CE_2_Lite_5G__Blue_Tide__6GB_RAM__128GB_Storage_.jpg	2025-10-30 12:18:18.78761	2025-10-30 12:18:18.78761	\N
43	6	OnePlus Bullets Z2 Bluetooth Wireless in Ear Earphones with Mic, Bombastic Bass - 12.4 Mm Drivers, 10 Mins Charge - 20 Hrs...	\N	0	0	public/uploads/images/OnePlus_Bullets_Z2_Bluetooth_Wireless_in_Ear_Earphones_with_Mic__Bombastic_Bass___12_4_Mm_Drivers__10_Mins_Charge___20_Hrs___.jpg	2025-10-30 12:18:18.940525	2025-10-30 12:18:18.940525	\N
44	30	Samsung Galaxy M33 5G (Mystique Green, 6GB, 128GB Storage) | 6000mAh Battery | Upto 12GB RAM with RAM Plus | Travel Adapte...	\N	0	0	public/uploads/images/Samsung_Galaxy_M33_5G__Mystique_Green__6GB__128GB_Storage____6000mAh_Battery___Upto_12GB_RAM_with_RAM_Plus___Travel_Adapte___.jpg	2025-10-30 12:18:19.113238	2025-10-30 12:18:19.113238	\N
45	4	OnePlus Nord CE 2 Lite 5G (Black Dusk, 6GB RAM, 128GB Storage)	\N	0	0	public/uploads/images/OnePlus_Nord_CE_2_Lite_5G__Black_Dusk__6GB_RAM__128GB_Storage_.jpg	2025-10-30 12:18:19.291118	2025-10-30 12:18:19.291118	\N
46	24	Redmi 10 Power (Sporty Orange, 8GB RAM, 128GB Storage)	\N	0	0	public/uploads/images/Redmi_10_Power__Sporty_Orange__8GB_RAM__128GB_Storage_.jpg	2025-10-30 12:18:19.409475	2025-10-30 12:18:19.409475	\N
47	19	boAt Airdopes 141 Bluetooth Truly Wireless in Ear Earbuds with mic, 42H Playtime, Beast Mode(Low Latency Upto 80ms) for Ga...	\N	0	0	public/uploads/images/boAt_Airdopes_141_Bluetooth_Truly_Wireless_in_Ear_Earbuds_with_mic__42H_Playtime__Beast_Mode_Low_Latency_Upto_80ms__for_Ga___.jpg	2025-10-30 12:18:19.598845	2025-10-30 12:18:19.598845	\N
48	24	Apple 20W USB-C Power Adapter (for iPhone, iPad & AirPods)	\N	0	0	public/uploads/images/Apple_20W_USB_C_Power_Adapter__for_iPhone__iPad___AirPods_.jpg	2025-10-30 12:18:19.722834	2025-10-30 12:18:19.722834	\N
49	29	Fire-Boltt Ninja Call Pro Plus 1.83" Smart Watch with Bluetooth Calling, AI Voice Assistance, 100 Sports Modes IP67 Ratin...	\N	0	0	public/uploads/images/Fire_Boltt_Ninja_Call_Pro_Plus_1_83__Smart_Watch_with_Bluetooth_Calling__AI_Voice_Assistance__100_Sports_Modes_IP67_Ratin___.jpg	2025-10-30 12:18:19.932828	2025-10-30 12:18:19.932828	\N
50	1	Samsung Galaxy M33 5G (Emerald Brown, 6GB, 128GB Storage) | 6000mAh Battery | Upto 12GB RAM with RAM Plus | Travel Adapter...	\N	0	0	public/uploads/images/Samsung_Galaxy_M33_5G__Emerald_Brown__6GB__128GB_Storage____6000mAh_Battery___Upto_12GB_RAM_with_RAM_Plus___Travel_Adapter___.jpg	2025-10-30 12:18:20.07127	2025-10-30 12:18:20.07127	\N
51	24	realme narzo 50A Prime (Flash Black, 4GB RAM+64GB Storage) Full High Definition+ Display |50MP AI Triple Camera| Charger I...	\N	0	0	public/uploads/images/realme_narzo_50A_Prime__Flash_Black__4GB_RAM_64GB_Storage__Full_High_Definition__Display__50MP_AI_Triple_Camera__Charger_I___.jpg	2025-10-30 12:18:27.43739	2025-10-30 12:18:27.43739	\N
52	25	Redmi A1 (Light Blue, 2GB RAM, 32GB Storage) | Segment Best AI Dual Cam | 5000mAh Battery | Leather Texture Design | Andro...	\N	0	0	public/uploads/images/Redmi_A1__Light_Blue__2GB_RAM__32GB_Storage____Segment_Best_AI_Dual_Cam___5000mAh_Battery___Leather_Texture_Design___Andro___.jpg	2025-10-30 12:18:28.688038	2025-10-30 12:18:28.688038	\N
53	7	OnePlus Nord CE 2 Lite 5G (Blue Tide, 8GB RAM, 128GB Storage)	\N	0	0	public/uploads/images/OnePlus_Nord_CE_2_Lite_5G__Blue_Tide__8GB_RAM__128GB_Storage_.jpg	2025-10-30 12:18:28.810794	2025-10-30 12:18:28.810794	\N
54	21	boAt Airdopes Atom 81 True Wireless in Ear Earbuds with Upto 50H Playtime, Quad Mics ENx Tech, 13MM Drivers, Beast Mode(50...	\N	0	0	public/uploads/images/boAt_Airdopes_Atom_81_True_Wireless_in_Ear_Earbuds_with_Upto_50H_Playtime__Quad_Mics_ENx_Tech__13MM_Drivers__Beast_Mode_50___.jpg	2025-10-30 12:18:28.938562	2025-10-30 12:18:28.938562	\N
55	25	boAt Airdopes 141 Bluetooth Truly Wireless in Ear Earbuds with 42H Playtime, Beast Mode(Low Latency Upto 80ms) for Gaming,...	\N	0	0	public/uploads/images/boAt_Airdopes_141_Bluetooth_Truly_Wireless_in_Ear_Earbuds_with_42H_Playtime__Beast_Mode_Low_Latency_Upto_80ms__for_Gaming____.jpg	2025-10-30 12:18:29.065581	2025-10-30 12:18:29.065581	\N
56	15	boAt BassHeads 100 in-Ear Wired Headphones with Mic (Black)	\N	0	0	public/uploads/images/boAt_BassHeads_100_in_Ear_Wired_Headphones_with_Mic__Black_.jpg	2025-10-30 12:18:29.204164	2025-10-30 12:18:29.204164	\N
57	18	boAt Rockerz 330 Bluetooth Wireless in Ear Earphones with mic, Upto 30 Hours Playtime, ASAP Charge, Signature Sound, Dual ...	\N	0	0	public/uploads/images/boAt_Rockerz_330_Bluetooth_Wireless_in_Ear_Earphones_with_mic__Upto_30_Hours_Playtime__ASAP_Charge__Signature_Sound__Dual____.jpg	2025-10-30 12:18:29.347925	2025-10-30 12:18:29.347925	\N
58	29	Lapster 5-in-1 Multi-Function Laptop Cleaning Brush/Keyboard Cleaning kit/Gadget Cleaning kit Gap Duster Key-Cap Puller fo...	\N	0	0	public/uploads/images/Lapster_5_in_1_Multi_Function_Laptop_Cleaning_Brush_Keyboard_Cleaning_kit_Gadget_Cleaning_kit_Gap_Duster_Key_Cap_Puller_fo___.jpg	2025-10-30 12:18:29.495591	2025-10-30 12:18:29.495591	\N
59	19	boAt Wave Call Smart Watch, Smart Talk with Advanced Dedicated Bluetooth Calling Chip, 1.69 HD Display with 550 NITS & 70%...	\N	0	0	public/uploads/images/boAt_Wave_Call_Smart_Watch__Smart_Talk_with_Advanced_Dedicated_Bluetooth_Calling_Chip__1_69_HD_Display_with_550_NITS___70____.jpg	2025-10-30 12:18:29.624597	2025-10-30 12:18:29.624597	\N
60	16	OnePlus Bullets Z2 Bluetooth Wireless in Ear Earphones with Mic, Bombastic Bass - 12.4 Mm Drivers, 10 Mins Charge - 20 Hrs...	\N	0	0	public/uploads/images/OnePlus_Bullets_Z2_Bluetooth_Wireless_in_Ear_Earphones_with_Mic__Bombastic_Bass___12_4_Mm_Drivers__10_Mins_Charge___20_Hrs___.jpg	2025-10-30 12:18:29.804035	2025-10-30 12:18:29.804035	\N
61	2	Godrej aer Matic Kit (Machine + 1 Refill) - Automatic Room Fresheners with Flexi Control Spray | Violet Valley Bloom | 220...	\N	0	0	public/uploads/images/Godrej_aer_Matic_Kit__Machine___1_Refill____Automatic_Room_Fresheners_with_Flexi_Control_Spray___Violet_Valley_Bloom___220___.jpg	2025-10-30 12:18:29.956725	2025-10-30 12:18:29.956725	\N
62	30	Presto! Oxo-Biodegradable Garbage Bags, Large (24 x 32 inches) - 15 bags/roll (Pack of 6, Black)	\N	0	0	public/uploads/images/Presto__Oxo_Biodegradable_Garbage_Bags__Large__24_x_32_inches____15_bags_roll__Pack_of_6__Black_.jpg	2025-10-30 12:18:30.097175	2025-10-30 12:18:30.097175	\N
63	3	Happilo 100% Natural Premium 200g Whole Cashews | Whole Crunchy Cashew | Premium Kaju nuts | Nutritious & Delicious | Glut...	\N	0	0	public/uploads/images/Happilo_100__Natural_Premium_200g_Whole_Cashews___Whole_Crunchy_Cashew___Premium_Kaju_nuts___Nutritious___Delicious___Glut___.jpg	2025-10-30 12:18:30.222909	2025-10-30 12:18:30.222909	\N
64	11	beatXP Kitchen Scale Multipurpose Portable Electronic Digital Weighing Scale | Weight Machine With Back light LCD Display...	\N	0	0	public/uploads/images/beatXP_Kitchen_Scale_Multipurpose_Portable_Electronic_Digital_Weighing_Scale___Weight_Machine_With_Back_light_LCD_Display___.jpg	2025-10-30 12:18:30.352256	2025-10-30 12:18:30.352256	\N
65	21	Dettol Antiseptic Liquid for First Aid , Surface Disinfection and Personal Hygiene , 1000ml	\N	0	0	public/uploads/images/Dettol_Antiseptic_Liquid_for_First_Aid___Surface_Disinfection_and_Personal_Hygiene___1000ml.jpg	2025-10-30 12:18:30.497646	2025-10-30 12:18:30.497646	\N
66	22	Scotch Double Sided Heavy Duty Tape(1m holds 4.5Kgs) for indoor hanging applications (Photo frames, Mirrors, Key Holders, ...	\N	0	0	public/uploads/images/Scotch_Double_Sided_Heavy_Duty_Tape_1m_holds_4_5Kgs__for_indoor_hanging_applications__Photo_frames__Mirrors__Key_Holders_____.jpg	2025-10-30 12:18:30.698228	2025-10-30 12:18:30.698228	\N
67	18	Good knight Gold Flash, Mosquito Repellent Refill | 45ml each (Pack of 4)	\N	0	0	public/uploads/images/Good_knight_Gold_Flash__Mosquito_Repellent_Refill___45ml_each__Pack_of_4_.jpg	2025-10-30 12:18:30.856296	2025-10-30 12:18:30.856296	\N
68	26	Bajaj DX-6 1000W Dry Iron with Advance Soleplate and Anti-bacterial German Coating Technology, White	\N	0	0	public/uploads/images/Bajaj_DX_6_1000W_Dry_Iron_with_Advance_Soleplate_and_Anti_bacterial_German_Coating_Technology__White.jpg	2025-10-30 12:18:30.975473	2025-10-30 12:18:30.975473	\N
69	4	Maggi 2-Minute Masala Instant Noodles, 420 grams Pouch	\N	0	0	public/uploads/images/Maggi_2_Minute_Masala_Instant_Noodles__420_grams_Pouch.jpg	2025-10-30 12:18:36.316501	2025-10-30 12:18:36.316501	\N
70	21	STRIFF Adjustable Laptop Tabletop Stand Patented Riser Ventilated Portable Foldable Compatible with MacBook Notebook Table...	\N	0	0	public/uploads/images/STRIFF_Adjustable_Laptop_Tabletop_Stand_Patented_Riser_Ventilated_Portable_Foldable_Compatible_with_MacBook_Notebook_Table___.jpg	2025-10-30 12:18:36.515417	2025-10-30 12:18:36.515417	\N
71	8	Scotch-Brite 2-in-1 Bucket Spin Mop (Green, 2 Refills), 4 Pcs	\N	0	0	public/uploads/images/Scotch_Brite_2_in_1_Bucket_Spin_Mop__Green__2_Refills___4_Pcs.jpg	2025-10-30 12:18:36.693633	2025-10-30 12:18:36.693633	\N
72	14	Tosaa Dry Fruit Cutter, Slicer, Grinder, Chocolate Cutter and Butter Slicer with 3 in 1 Blade, Almonds, Cashews- Color May...	\N	0	0	public/uploads/images/Tosaa_Dry_Fruit_Cutter__Slicer__Grinder__Chocolate_Cutter_and_Butter_Slicer_with_3_in_1_Blade__Almonds__Cashews__Color_May___.jpg	2025-10-30 12:18:36.897426	2025-10-30 12:18:36.897426	\N
73	14	Dettol Skincare Moisturizing Bathing Soap Bar With Glycerine (Buy 4 Get 1 Free - 125G Each), Combo Offer On Bath Soap	\N	0	0	public/uploads/images/Dettol_Skincare_Moisturizing_Bathing_Soap_Bar_With_Glycerine__Buy_4_Get_1_Free___125G_Each___Combo_Offer_On_Bath_Soap.jpg	2025-10-30 12:18:38.073229	2025-10-30 12:18:38.073229	\N
74	23	Involve Your Senses One Musk Organic Car Perfume Bar, Involve Your Senses Strong Fiber Air Freshener to Freshen'up Your Ca...	\N	0	0	public/uploads/images/Involve_Your_Senses_One_Musk_Organic_Car_Perfume_Bar__Involve_Your_Senses_Strong_Fiber_Air_Freshener_to_Freshen_up_Your_Ca___.jpg	2025-10-30 12:18:39.264278	2025-10-30 12:18:39.264278	\N
75	16	Sunfeast Dark Fantasy Choco Fills, 300g, Original Filled Cookies with Choco Crème	\N	0	0	public/uploads/images/Sunfeast_Dark_Fantasy_Choco_Fills__300g__Original_Filled_Cookies_with_Choco_Cr__me.jpg	2025-10-30 12:18:39.407912	2025-10-30 12:18:39.407912	\N
76	17	Recron Certified Dream Fibre Pillow (16X24, Fiber;Microfiber, White, Pack Of 2)	\N	0	0	public/uploads/images/Recron_Certified_Dream_Fibre_Pillow__16X24__Fiber_Microfiber__White__Pack_Of_2_.jpg	2025-10-30 12:18:39.547735	2025-10-30 12:18:39.547735	\N
77	20	Dettol Liquid Disinfectant for Floor Cleaner, Surface Disinfection , Personal Hygiene (Lime Fresh , 1L)	\N	0	0	public/uploads/images/Dettol_Liquid_Disinfectant_for_Floor_Cleaner__Surface_Disinfection___Personal_Hygiene__Lime_Fresh___1L_.jpg	2025-10-30 12:18:40.69559	2025-10-30 12:18:40.69559	\N
78	16	Scotch-Brite Rubber Heavy Duty Hand gloves for Dishwashing, gardening, kitchen cleaning ( Inner cotton lining for comfor...	\N	0	0	public/uploads/images/Scotch_Brite_Rubber_Heavy_Duty_Hand_gloves_for_Dishwashing__gardening__kitchen_cleaning___Inner_cotton_lining_for_comfor___.jpg	2025-10-30 12:18:40.811972	2025-10-30 12:18:40.811972	\N
79	3	GM 3060 E-Book 4 + 1 Power Strip 240 Volts with Master Switch, Indicator, Safety Shutter & 4 International sockets, Red & ...	\N	0	0	public/uploads/images/GM_3060_E_Book_4___1_Power_Strip_240_Volts_with_Master_Switch__Indicator__Safety_Shutter___4_International_sockets__Red______.jpg	2025-10-30 12:18:40.94012	2025-10-30 12:18:40.94012	\N
80	11	Wakefit Height Adjustable Hollow Fibre Sleeping Pillow with Zip | Set of 2 (White and Grey,  27 x 16 Inches) 3 Months Warr...	\N	0	0	public/uploads/images/Wakefit_Height_Adjustable_Hollow_Fibre_Sleeping_Pillow_with_Zip___Set_of_2__White_and_Grey____27_x_16_Inches__3_Months_Warr___.jpg	2025-10-30 12:18:41.087336	2025-10-30 12:18:41.087336	\N
81	23	Meat Up Chicken Flavour Real Chicken Dog Biscuit For All Life Stages, 1kg (Buy 1 Get 1 Free)	\N	0	0	public/uploads/images/Meat_Up_Chicken_Flavour_Real_Chicken_Dog_Biscuit_For_All_Life_Stages__1kg__Buy_1_Get_1_Free_.jpg	2025-10-30 12:18:41.238539	2025-10-30 12:18:41.238539	\N
82	13	Purepet Ocean Fish Adult Dry Cat Food, 1.2kg	\N	0	0	public/uploads/images/Purepet_Ocean_Fish_Adult_Dry_Cat_Food__1_2kg.jpg	2025-10-30 12:18:41.4007	2025-10-30 12:18:41.4007	\N
83	17	Purepet Mackerel Adult Dry Cat Food, 1.2 kg	\N	0	0	public/uploads/images/Purepet_Mackerel_Adult_Dry_Cat_Food__1_2_kg.jpg	2025-10-30 12:18:41.563958	2025-10-30 12:18:41.563958	\N
84	22	Drools Chicken and Egg Adult Dry Dog Food, 3 kg with Free 1.2 kg	\N	0	0	public/uploads/images/Drools_Chicken_and_Egg_Adult_Dry_Dog_Food__3_kg_with_Free_1_2_kg.jpg	2025-10-30 12:18:41.696656	2025-10-30 12:18:41.696656	\N
85	7	Pedigree Adult Dry Dog Food, Chicken & Vegetables Flavour, 3kg Pack	\N	0	0	public/uploads/images/Pedigree_Adult_Dry_Dog_Food__Chicken___Vegetables_Flavour__3kg_Pack.jpg	2025-10-30 12:18:41.903131	2025-10-30 12:18:41.903131	\N
86	28	Pedigree Adult Wet Dog Food, Chicken and Liver Chunks Flavour in Gravy with Vegetables, 15 Pouches (15 x 70g)	\N	0	0	public/uploads/images/Pedigree_Adult_Wet_Dog_Food__Chicken_and_Liver_Chunks_Flavour_in_Gravy_with_Vegetables__15_Pouches__15_x_70g_.jpg	2025-10-30 12:18:42.03376	2025-10-30 12:18:42.03376	\N
87	30	Pedigree Puppy Dry Dog Food, Chicken & Milk, 3kg Pack	\N	0	0	public/uploads/images/Pedigree_Puppy_Dry_Dog_Food__Chicken___Milk__3kg_Pack.jpg	2025-10-30 12:18:42.176996	2025-10-30 12:18:42.176996	\N
88	4	Drools Absolute Calcium Bone Jar, Dog Treats For All Life Stages - 40 Pieces (600g)	\N	0	0	public/uploads/images/Drools_Absolute_Calcium_Bone_Jar__Dog_Treats_For_All_Life_Stages___40_Pieces__600g_.jpg	2025-10-30 12:18:42.328648	2025-10-30 12:18:42.328648	\N
89	3	Drools Chicken and Egg Puppy Dry Dog Food, 3kg with Free 1.2kg	\N	0	0	public/uploads/images/Drools_Chicken_and_Egg_Puppy_Dry_Dog_Food__3kg_with_Free_1_2kg.jpg	2025-10-30 12:18:42.453631	2025-10-30 12:18:42.453631	\N
90	3	Drools Optimum Performance Adult Dry Dog Food, Chicken Flavor, 10kg	\N	0	0	public/uploads/images/Drools_Optimum_Performance_Adult_Dry_Dog_Food__Chicken_Flavor__10kg.jpg	2025-10-30 12:18:42.593564	2025-10-30 12:18:42.593564	\N
91	23	Drools Adult(+1 year) Dry Cat Food, Ocean Fish, 3 kg + 1.2 kg Free	\N	0	0	public/uploads/images/Drools_Adult__1_year__Dry_Cat_Food__Ocean_Fish__3_kg___1_2_kg_Free.jpg	2025-10-30 12:18:42.737526	2025-10-30 12:18:42.737526	\N
92	21	Pedigree Puppy Wet Dog Food, Chicken in Gravy with Vegetables, 15 Pouches (15 x 70g)	\N	0	0	public/uploads/images/Pedigree_Puppy_Wet_Dog_Food__Chicken_in_Gravy_with_Vegetables__15_Pouches__15_x_70g_.jpg	2025-10-30 12:18:42.87694	2025-10-30 12:18:42.87694	\N
93	5	Purepet Clumping Lavender Fragrance Cat Litter (For multiple cats), 5kg	\N	0	0	public/uploads/images/Purepet_Clumping_Lavender_Fragrance_Cat_Litter__For_multiple_cats___5kg.jpg	2025-10-30 12:18:45.150447	2025-10-30 12:18:45.150447	\N
94	25	Purepet Chicken & Vegetable Adult Dry Dog Food, 20kg	\N	0	0	public/uploads/images/Purepet_Chicken___Vegetable_Adult_Dry_Dog_Food__20kg.jpg	2025-10-30 12:18:45.325353	2025-10-30 12:18:45.325353	\N
95	3	Drools Adult Wet Dog Food, Real Chicken and Chicken Liver Chunks in Gravy, 24 Pouches (24 x 150g)	\N	0	0	public/uploads/images/Drools_Adult_Wet_Dog_Food__Real_Chicken_and_Chicken_Liver_Chunks_in_Gravy__24_Pouches__24_x_150g_.jpg	2025-10-30 12:18:45.527211	2025-10-30 12:18:45.527211	\N
96	8	Whiskas Adult Dry Cat Food (1+ Years), Ocean Fish Flavour, 3kg Pack	\N	0	0	public/uploads/images/Whiskas_Adult_Dry_Cat_Food__1__Years___Ocean_Fish_Flavour__3kg_Pack.jpg	2025-10-30 12:18:46.759968	2025-10-30 12:18:46.759968	\N
97	22	Whiskas Kitten Dry Cat Food (2-12 Months), Ocean Fish with Milk Flavour, 3kg Pack	\N	0	0	public/uploads/images/Whiskas_Kitten_Dry_Cat_Food__2_12_Months___Ocean_Fish_with_Milk_Flavour__3kg_Pack.jpg	2025-10-30 12:18:47.983615	2025-10-30 12:18:47.983615	\N
98	8	Pet Pattern Advance Cat Litter 10 KGS Litter 99.99% Dust Free	\N	0	0	public/uploads/images/Pet_Pattern_Advance_Cat_Litter_10_KGS_Litter_99_99__Dust_Free.jpg	2025-10-30 12:18:48.13753	2025-10-30 12:18:48.13753	\N
99	4	Whiskas Adult Wet Cat Food (1+Years), Salmon in Gravy Flavour, 12 Pouches (12 x 85g)	\N	0	0	public/uploads/images/Whiskas_Adult_Wet_Cat_Food__1_Years___Salmon_in_Gravy_Flavour__12_Pouches__12_x_85g_.jpg	2025-10-30 12:18:48.352417	2025-10-30 12:18:48.352417	\N
100	24	Whiskas Kitten Wet Cat Food (2-12 Months), Tuna in Jelly Flavour, 12 Pouches (12 x 85g)	\N	0	0	public/uploads/images/Whiskas_Kitten_Wet_Cat_Food__2_12_Months___Tuna_in_Jelly_Flavour__12_Pouches__12_x_85g_.jpg	2025-10-30 12:18:48.553767	2025-10-30 12:18:48.553767	\N
101	10	Aqualogica Glow+ Dewy Sunscreen SPF 50 PA+++ For UVA/B & Blue Light Protection, for Glowing & Well Protected Skin, Cream, 50G	\N	0	0	public/uploads/images/Aqualogica_Glow__Dewy_Sunscreen_SPF_50_PA____For_UVA_B___Blue_Light_Protection__for_Glowing___Well_Protected_Skin__Cream__50G.jpg	2025-10-30 12:18:48.763934	2025-10-30 12:18:48.763934	\N
102	26	MARVIK Soft Silicone Adjustable Band Strap Compatible for Oneplus Smart Band & Oppo Smart Band	\N	0	0	public/uploads/images/MARVIK_Soft_Silicone_Adjustable_Band_Strap_Compatible_for_Oneplus_Smart_Band___Oppo_Smart_Band.jpg	2025-10-30 12:18:48.972152	2025-10-30 12:18:48.972152	\N
103	10	108 Panchatantra Stories for Children (Illustrated) - Story Book for Kids - Moral Stories - Bedtime Stories - 3 Years to 1...	\N	0	0	public/uploads/images/108_Panchatantra_Stories_for_Children__Illustrated____Story_Book_for_Kids___Moral_Stories___Bedtime_Stories___3_Years_to_1___.jpg	2025-10-30 12:18:49.115515	2025-10-30 12:18:49.115515	\N
104	10	Black and White and Blue: Adult Cinema From the Victorian Age to the VCR	\N	0	0	public/uploads/images/Black_and_White_and_Blue__Adult_Cinema_From_the_Victorian_Age_to_the_VCR.jpg	2025-10-30 12:18:49.306286	2025-10-30 12:18:49.306286	\N
105	6	SAFARI 15 Ltrs Sea Blue Casual/School/College Backpack (DAYPACKNEO15CBSEB)	\N	0	0	public/uploads/images/SAFARI_15_Ltrs_Sea_Blue_Casual_School_College_Backpack__DAYPACKNEO15CBSEB_.jpg	2025-10-30 12:18:49.897869	2025-10-30 12:18:49.897869	\N
106	21	The Derma Co 1% Hyaluronic Sunscreen Aqua Ultra Light Gel with SPF 50 PA++++ For Broad Spectrum, UV A, UV B & Blue Light P...	\N	0	0	public/uploads/images/The_Derma_Co_1__Hyaluronic_Sunscreen_Aqua_Ultra_Light_Gel_with_SPF_50_PA_____For_Broad_Spectrum__UV_A__UV_B___Blue_Light_P___.jpg	2025-10-30 12:18:50.034283	2025-10-30 12:18:50.034283	\N
107	4	Noise ColorFit Pulse Grand Smart Watch with 1.69"(4.29cm) HD Display, 60 Sports Modes, 150 Watch Faces, Fast Charge, Spo2,...	\N	0	0	public/uploads/images/Noise_ColorFit_Pulse_Grand_Smart_Watch_with_1_69__4_29cm__HD_Display__60_Sports_Modes__150_Watch_Faces__Fast_Charge__Spo2____.jpg	2025-10-30 12:18:50.212331	2025-10-30 12:18:50.212331	\N
108	23	New Fastrack Reflex Beat+ 1.69” UltraVU Display|500 Nits Brightness|60 Sports Modes|24*7 Heart Rate Monitor|SpO2 Monitor|S...	\N	0	0	public/uploads/images/New_Fastrack_Reflex_Beat__1_69____UltraVU_Display_500_Nits_Brightness_60_Sports_Modes_24_7_Heart_Rate_Monitor_SpO2_Monitor_S___.jpg	2025-10-30 12:18:50.35078	2025-10-30 12:18:50.35078	\N
109	7	Soundproof Earmuffs, Anti-Noise Earmuffs Lightweight Compact Adjustment Foldable for Worker for for Shooter(Green)	\N	0	0	public/uploads/images/Soundproof_Earmuffs__Anti_Noise_Earmuffs_Lightweight_Compact_Adjustment_Foldable_for_Worker_for_for_Shooter_Green_.jpg	2025-10-30 12:18:50.545685	2025-10-30 12:18:50.545685	\N
110	7	ZORBES® Dust Cover for SONY PS5 Console, Dust Proof Cover Protective Case Anti Scratch Waterproof Case for Sony PlayStatio...	\N	0	0	public/uploads/images/ZORBES___Dust_Cover_for_SONY_PS5_Console__Dust_Proof_Cover_Protective_Case_Anti_Scratch_Waterproof_Case_for_Sony_PlayStatio___.jpg	2025-10-30 12:18:50.669767	2025-10-30 12:18:50.669767	\N
111	1	Phonic Reader (Illustrated) (Set of 6 Books) - Story Book for Kids - Bedtime Stories - 2 Years to 6 Years Old - Read Aloud...	\N	0	0	public/uploads/images/Phonic_Reader__Illustrated___Set_of_6_Books____Story_Book_for_Kids___Bedtime_Stories___2_Years_to_6_Years_Old___Read_Aloud___.jpg	2025-10-30 12:18:50.876238	2025-10-30 12:18:50.876238	\N
112	20	Brado Jewellery Multi Wearing Heart Necklace 4 Heart Magnetic Rose Gold Necklace Pendant Heart Toggle Necklace Diamond Wom...	\N	0	0	public/uploads/images/Brado_Jewellery_Multi_Wearing_Heart_Necklace_4_Heart_Magnetic_Rose_Gold_Necklace_Pendant_Heart_Toggle_Necklace_Diamond_Wom___.jpg	2025-10-30 12:18:50.997394	2025-10-30 12:18:50.997394	\N
113	15	Skybags Brat Black 46 Cms Casual Backpack	\N	0	0	public/uploads/images/Skybags_Brat_Black_46_Cms_Casual_Backpack.jpg	2025-10-30 12:18:51.128797	2025-10-30 12:18:51.128797	\N
114	5	Amazon Brand - Solimo 3 Ply Toilet Paper/Tissue Roll - 12 Rolls (160 Pulls Per Roll)	\N	0	0	public/uploads/images/Amazon_Brand___Solimo_3_Ply_Toilet_Paper_Tissue_Roll___12_Rolls__160_Pulls_Per_Roll_.jpg	2025-10-30 12:18:51.262254	2025-10-30 12:18:51.262254	\N
115	28	NAPA HIDE Tan Crunch Leather Wallet for Men	\N	0	0	public/uploads/images/NAPA_HIDE_Tan_Crunch_Leather_Wallet_for_Men.jpg	2025-10-30 12:18:51.409884	2025-10-30 12:18:51.409884	\N
116	10	Polyester Bag, Lightweight Backpack Bag Handbag Home Storage Tool for Birthdays(AA801)	\N	0	0	public/uploads/images/Polyester_Bag__Lightweight_Backpack_Bag_Handbag_Home_Storage_Tool_for_Birthdays_AA801_.jpg	2025-10-30 12:18:51.606163	2025-10-30 12:18:51.606163	\N
117	10	Philips GC1905 1440-Watt Steam Iron with Spray (Blue)	\N	0	0	public/uploads/images/Philips_GC1905_1440_Watt_Steam_Iron_with_Spray__Blue_.jpg	2025-10-30 12:18:51.746463	2025-10-30 12:18:51.746463	\N
118	14	TIMEWEAR Analog Day Date Functioning Stainless Steel Chain Watch for Men	\N	0	0	public/uploads/images/TIMEWEAR_Analog_Day_Date_Functioning_Stainless_Steel_Chain_Watch_for_Men.jpg	2025-10-30 12:18:51.912298	2025-10-30 12:18:51.912298	\N
119	7	Jumbo Colouring Book - Activity Colouring Book for 3 to 5 years old kids - Gift to children for painting, drawing and colo...	\N	0	0	public/uploads/images/Jumbo_Colouring_Book___Activity_Colouring_Book_for_3_to_5_years_old_kids___Gift_to_children_for_painting__drawing_and_colo___.jpg	2025-10-30 12:18:55.234658	2025-10-30 12:18:55.234658	\N
120	9	Cetaphil Face Wash Gentle Skin Cleanser for Dry to Normal, Sensitive Skin, 125 ml Hydrating Face Wash with Niacinamide, Vi...	\N	0	0	public/uploads/images/Cetaphil_Face_Wash_Gentle_Skin_Cleanser_for_Dry_to_Normal__Sensitive_Skin__125_ml_Hydrating_Face_Wash_with_Niacinamide__Vi___.jpg	2025-10-30 12:18:55.744469	2025-10-30 12:18:55.744469	\N
121	19	EIO New Born Baby Gift Set -13 Piecess (Pink)	\N	0	0	public/uploads/images/EIO_New_Born_Baby_Gift_Set__13_Piecess__Pink_.jpg	2025-10-30 12:18:55.911605	2025-10-30 12:18:55.911605	\N
122	30	exciting Lives - Vintage Motorbike Pocket Watch Keychain - Gift for Birthday, Anniversary - for Brother, Boyfriend, Friend...	\N	0	0	public/uploads/images/exciting_Lives___Vintage_Motorbike_Pocket_Watch_Keychain___Gift_for_Birthday__Anniversary___for_Brother__Boyfriend__Friend___.jpg	2025-10-30 12:18:56.030773	2025-10-30 12:18:56.030773	\N
123	20	Jewel string by Bk arts Evil Eye Baby Nazaria adjustable (1pair) Size for newborn baby to 3 year child girl boy (unisex) n...	\N	0	0	public/uploads/images/Jewel_string_by_Bk_arts_Evil_Eye_Baby_Nazaria_adjustable__1pair__Size_for_newborn_baby_to_3_year_child_girl_boy__unisex__n___.jpg	2025-10-30 12:18:56.32462	2025-10-30 12:18:56.32462	\N
124	11	Superminis Unisex-baby's Bootie	\N	0	0	public/uploads/images/Superminis_Unisex_baby_s_Bootie.jpg	2025-10-30 12:18:56.463836	2025-10-30 12:18:56.463836	\N
125	2	My Newborn Baby Mittens Caps Gloves and Booty Combo Set - Pair of 3 (Assorted Colours, 0-3 Months) | Unisex Booty Set | Du...	\N	0	0	public/uploads/images/My_Newborn_Baby_Mittens_Caps_Gloves_and_Booty_Combo_Set___Pair_of_3__Assorted_Colours__0_3_Months____Unisex_Booty_Set___Du___.jpg	2025-10-30 12:18:57.028901	2025-10-30 12:18:57.028901	\N
126	10	DHRUVS COLLECTION 92.5 Pure Silver Black Beads Crystal Nazariya Bracelet for Baby Boys & Girls - Set of 2	\N	0	0	public/uploads/images/DHRUVS_COLLECTION_92_5_Pure_Silver_Black_Beads_Crystal_Nazariya_Bracelet_for_Baby_Boys___Girls___Set_of_2.jpg	2025-10-30 12:18:57.17575	2025-10-30 12:18:57.17575	\N
127	29	Bold N Elegant - Be Bold Inside & Elegant Outside Kid's Cotton T-Shirt	\N	0	0	public/uploads/images/Bold_N_Elegant___Be_Bold_Inside___Elegant_Outside_Kid_s_Cotton_T_Shirt.jpg	2025-10-30 12:18:57.305729	2025-10-30 12:18:57.305729	\N
128	13	NPRC Unisex Wool Cap (436_Multicolor_M)	\N	0	0	public/uploads/images/NPRC_Unisex_Wool_Cap__436_Multicolor_M_.jpg	2025-10-30 12:18:57.439336	2025-10-30 12:18:57.439336	\N
129	21	SooWoo® Boy’s Anti-Skid Grip Cotton Socks	\N	0	0	public/uploads/images/SooWoo___Boy___s_Anti_Skid_Grip_Cotton_Socks.jpg	2025-10-30 12:18:59.69235	2025-10-30 12:18:59.69235	\N
130	9	Coolz Kids Chu-Chu Sound Musical First Walking Sandals C-06 for Baby Boys and Baby Girls Age 12-24 Months	\N	0	0	public/uploads/images/Coolz_Kids_Chu_Chu_Sound_Musical_First_Walking_Sandals_C_06_for_Baby_Boys_and_Baby_Girls_Age_12_24_Months.jpg	2025-10-30 12:18:59.843747	2025-10-30 12:18:59.843747	\N
131	26	vaghbhatt baby hair band Multi-Colour Nylon Lace Head Band For Girls, Hairbands, Ribbon Boutique, Elastic Bow Bowknot for ...	\N	0	0	public/uploads/images/vaghbhatt_baby_hair_band_Multi_Colour_Nylon_Lace_Head_Band_For_Girls__Hairbands__Ribbon_Boutique__Elastic_Bow_Bowknot_for____.jpg	2025-10-30 12:18:59.972779	2025-10-30 12:18:59.972779	\N
132	21	LuvLap 100% Cotton Baby Caps, Mittens and Booties Combo Set for 0-6 Months - Pack of 2 (Assorted)	\N	0	0	public/uploads/images/LuvLap_100__Cotton_Baby_Caps__Mittens_and_Booties_Combo_Set_for_0_6_Months___Pack_of_2__Assorted_.jpg	2025-10-30 12:19:00.161708	2025-10-30 12:19:00.161708	\N
133	7	Kids Fitness Tracker Watch for Girls Boys, Digital Watch with Alarm Clock, Stopwatch, Sleep Monitor, No App Sport Watches ...	\N	0	0	public/uploads/images/Kids_Fitness_Tracker_Watch_for_Girls_Boys__Digital_Watch_with_Alarm_Clock__Stopwatch__Sleep_Monitor__No_App_Sport_Watches____.jpg	2025-10-30 12:19:00.291308	2025-10-30 12:19:00.291308	\N
134	27	CHIU Chu-Chu Black Shoes with Double Strap for Baby Boys & Baby Girls	\N	0	0	public/uploads/images/CHIU_Chu_Chu_Black_Shoes_with_Double_Strap_for_Baby_Boys___Baby_Girls.jpg	2025-10-30 12:19:00.52893	2025-10-30 12:19:00.52893	\N
135	5	Wearville New Born Baby Boy's & Baby Girls jabla Clothing Top Set(Multicolored),Pack of 10	\N	0	0	public/uploads/images/Wearville_New_Born_Baby_Boy_s___Baby_Girls_jabla_Clothing_Top_Set_Multicolored__Pack_of_10.jpg	2025-10-30 12:19:00.640625	2025-10-30 12:19:00.640625	\N
136	5	DHRUVS COLLECTION Exclusive BIS Hallmarked 925 Pure Silver Evil Eye Baby Nazariya Bracelets With Black Crystal & Silver Be...	\N	0	0	public/uploads/images/DHRUVS_COLLECTION_Exclusive_BIS_Hallmarked_925_Pure_Silver_Evil_Eye_Baby_Nazariya_Bracelets_With_Black_Crystal___Silver_Be___.jpg	2025-10-30 12:19:00.772112	2025-10-30 12:19:00.772112	\N
137	12	Luv Lap Liquid Cleanser, Anti-Bacterial, Food Grade, For Baby Bottles, Accessories and Vegetables, 1.5ltr	\N	0	0	public/uploads/images/Luv_Lap_Liquid_Cleanser__Anti_Bacterial__Food_Grade__For_Baby_Bottles__Accessories_and_Vegetables__1_5ltr.jpg	2025-10-30 12:19:00.897771	2025-10-30 12:19:00.897771	\N
138	1	CUTEABLY unisex-baby Multicolored Booties - 6 Months (Set of 2 Pairs)	\N	0	0	public/uploads/images/CUTEABLY_unisex_baby_Multicolored_Booties___6_Months__Set_of_2_Pairs_.jpg	2025-10-30 12:19:01.990359	2025-10-30 12:19:01.990359	\N
139	24	DKNY Unisex-Child Stassi Menia (Little Big Kid) Platform	\N	0	0	public/uploads/images/DKNY_Unisex_Child_Stassi_Menia__Little_Big_Kid__Platform.jpg	2025-10-30 12:19:02.162693	2025-10-30 12:19:02.162693	\N
140	3	Li'l Cupid Regular Fit Hooded Fleece Sweatshirt for Kids Boys & Girls	\N	0	0	public/uploads/images/Li_l_Cupid_Regular_Fit_Hooded_Fleece_Sweatshirt_for_Kids_Boys___Girls.jpg	2025-10-30 12:19:02.517384	2025-10-30 12:19:02.517384	\N
141	11	Skybags Brat Black 46 Cms Casual Backpack	\N	0	0	public/uploads/images/Skybags_Brat_Black_46_Cms_Casual_Backpack.jpg	2025-10-30 12:19:02.735078	2025-10-30 12:19:02.735078	\N
142	3	SAFARI 15 Ltrs Sea Blue Casual/School/College Backpack (DAYPACKNEO15CBSEB)	\N	0	0	public/uploads/images/SAFARI_15_Ltrs_Sea_Blue_Casual_School_College_Backpack__DAYPACKNEO15CBSEB_.jpg	2025-10-30 12:19:02.893589	2025-10-30 12:19:02.893589	\N
143	6	Wesley Milestone 2.0 Casual Waterproof Laptop Backpack/Office Bag/School Bag/College Bag/Business Bag/Travel Backpack (Dim...	\N	0	0	public/uploads/images/Wesley_Milestone_2_0_Casual_Waterproof_Laptop_Backpack_Office_Bag_School_Bag_College_Bag_Business_Bag_Travel_Backpack__Dim___.jpg	2025-10-30 12:19:03.097475	2025-10-30 12:19:03.097475	\N
144	16	Gear Aspire 30L Water Restant Office Laptop Bag/Backpack for Men/Women/(Black)	\N	0	0	public/uploads/images/Gear_Aspire_30L_Water_Restant_Office_Laptop_Bag_Backpack_for_Men_Women__Black_.jpg	2025-10-30 12:19:03.238577	2025-10-30 12:19:03.238577	\N
145	24	Genie Iridescence School Bag for Girls, 17 inch Backpack for Women, 3 compartments Water Resistant Stylish and Trendy Coll...	\N	0	0	public/uploads/images/Genie_Iridescence_School_Bag_for_Girls__17_inch_Backpack_for_Women__3_compartments_Water_Resistant_Stylish_and_Trendy_Coll___.jpg	2025-10-30 12:19:03.398921	2025-10-30 12:19:03.398921	\N
146	10	FUR JADEN Anti Theft Number Lock Backpack Bag with 15.6 Inch Laptop Compartment, USB Charging Port & Organizer Pocket for ...	\N	0	0	public/uploads/images/FUR_JADEN_Anti_Theft_Number_Lock_Backpack_Bag_with_15_6_Inch_Laptop_Compartment__USB_Charging_Port___Organizer_Pocket_for____.jpg	2025-10-30 12:19:03.554333	2025-10-30 12:19:03.554333	\N
147	21	Safari Hitech 35 Ltrs Water Resistant Backpack - Blue, L (Hitech19Cbblu)	\N	0	0	public/uploads/images/Safari_Hitech_35_Ltrs_Water_Resistant_Backpack___Blue__L__Hitech19Cbblu_.jpg	2025-10-30 12:19:03.697653	2025-10-30 12:19:03.697653	\N
148	3	Half Moon 35 L Waterproof Laptop College School Office Bag Backpack for Men Women Boys Girls with 15.6 inch Padded Laptop ...	\N	0	0	public/uploads/images/Half_Moon_35_L_Waterproof_Laptop_College_School_Office_Bag_Backpack_for_Men_Women_Boys_Girls_with_15_6_inch_Padded_Laptop____.jpg	2025-10-30 12:19:03.833673	2025-10-30 12:19:03.833673	\N
149	14	Gear CarryOn 16L Foldable Water Resistant School Bag//Backpack/College Bag for Men/Women - Blue Black	\N	0	0	public/uploads/images/Gear_CarryOn_16L_Foldable_Water_Resistant_School_Bag__Backpack_College_Bag_for_Men_Women___Blue_Black.jpg	2025-10-30 12:19:03.981567	2025-10-30 12:19:03.981567	\N
150	7	American Tourister VALEX BLUE LAPTOP BACKPACK 28 Ltrs,Volume, LAPTOP COMPARTMENT, BOTTLE POCKET, FRONT ORGANIZER	\N	0	0	public/uploads/images/American_Tourister_VALEX_BLUE_LAPTOP_BACKPACK_28_Ltrs_Volume__LAPTOP_COMPARTMENT__BOTTLE_POCKET__FRONT_ORGANIZER.jpg	2025-10-30 12:19:04.111786	2025-10-30 12:19:04.111786	\N
151	5	Genie Glitter Backpack for Women - 3 compartments, Laptop Bags for Girls, Stylish and Trendy College Backpacks for Girls, ...	\N	0	0	public/uploads/images/Genie_Glitter_Backpack_for_Women___3_compartments__Laptop_Bags_for_Girls__Stylish_and_Trendy_College_Backpacks_for_Girls_____.jpg	2025-10-30 12:19:04.241064	2025-10-30 12:19:04.241064	\N
152	8	Safari 15 Ltrs Cherry Red Casual/School/College Backpack (DAYPACKNEO15CBCRE)	\N	0	0	public/uploads/images/Safari_15_Ltrs_Cherry_Red_Casual_School_College_Backpack__DAYPACKNEO15CBCRE_.jpg	2025-10-30 12:19:04.408379	2025-10-30 12:19:04.408379	\N
153	11	American Tourister 32 Ltrs Blue Casual Backpack (AMT FIZZ SCH BAG 02 - BLUE)	\N	0	0	public/uploads/images/American_Tourister_32_Ltrs_Blue_Casual_Backpack__AMT_FIZZ_SCH_BAG_02___BLUE_.jpg	2025-10-30 12:19:04.547762	2025-10-30 12:19:04.547762	\N
154	29	ADISA 15.6 inch Laptop Backpack Office Bag College Travel Back Pack 32 Ltrs (z-Navy Blue)	\N	0	0	public/uploads/images/ADISA_15_6_inch_Laptop_Backpack_Office_Bag_College_Travel_Back_Pack_32_Ltrs__z_Navy_Blue_.jpg	2025-10-30 12:19:04.699329	2025-10-30 12:19:04.699329	\N
155	29	Skybags Brat Sea Green 46 Cms Casual Backpack	\N	0	0	public/uploads/images/Skybags_Brat_Sea_Green_46_Cms_Casual_Backpack.jpg	2025-10-30 12:19:04.856173	2025-10-30 12:19:04.856173	\N
156	7	Zipline Unisex casual polyester 36 L Backpack School Bag Women Men Boys Girls children Daypack College Bag Book School Spo...	\N	0	0	public/uploads/images/Zipline_Unisex_casual_polyester_36_L_Backpack_School_Bag_Women_Men_Boys_Girls_children_Daypack_College_Bag_Book_School_Spo___.jpg	2025-10-30 12:19:05.004262	2025-10-30 12:19:05.004262	\N
157	25	Genie Spray School Bag for Girls, 19 inch Backpack for Women, 3 compartments Water Resistant Stylish and Trendy College Ba...	\N	0	0	public/uploads/images/Genie_Spray_School_Bag_for_Girls__19_inch_Backpack_for_Women__3_compartments_Water_Resistant_Stylish_and_Trendy_College_Ba___.jpg	2025-10-30 12:19:05.167692	2025-10-30 12:19:05.167692	\N
158	1	Mi Step Out 12 L Mini Backpack (Small Size, Dark Blue, Water Repellant)	\N	0	0	public/uploads/images/Mi_Step_Out_12_L_Mini_Backpack__Small_Size__Dark_Blue__Water_Repellant_.jpg	2025-10-30 12:19:05.374058	2025-10-30 12:19:05.374058	\N
159	27	Genie Camellia School Bag for Girls, 17 inch Backpack for Women, 3 compartments Water Resistant Stylish and Trendy College...	\N	0	0	public/uploads/images/Genie_Camellia_School_Bag_for_Girls__17_inch_Backpack_for_Women__3_compartments_Water_Resistant_Stylish_and_Trendy_College___.jpg	2025-10-30 12:19:05.551404	2025-10-30 12:19:05.551404	\N
160	5	FATMUG Laptop Bag For Men - Convertible Backpack For Office And Travel (Dark Grey,Oxford Fabric)	\N	0	0	public/uploads/images/FATMUG_Laptop_Bag_For_Men___Convertible_Backpack_For_Office_And_Travel__Dark_Grey_Oxford_Fabric_.jpg	2025-10-30 12:19:05.72728	2025-10-30 12:19:05.72728	\N
161	2	Electronic Spices 2.75 Inch 4ω (Ohm) 400w Max Power Dome Tweeter Speaker	\N	0	0	public/uploads/images/Electronic_Spices_2_75_Inch_4____Ohm__400w_Max_Power_Dome_Tweeter_Speaker.jpg	2025-10-30 12:19:08.025451	2025-10-30 12:19:08.025451	\N
162	9	ZQWINT Bluetooth Car Adapter, Mini USB Bluetooth 5.0 Transmitter Receiver Wireless 3.5mm Aux Jack Adapter Hands-Free Car K...	\N	0	0	public/uploads/images/ZQWINT_Bluetooth_Car_Adapter__Mini_USB_Bluetooth_5_0_Transmitter_Receiver_Wireless_3_5mm_Aux_Jack_Adapter_Hands_Free_Car_K___.jpg	2025-10-30 12:19:09.279366	2025-10-30 12:19:09.279366	\N
163	21	PROTECTRON 6.35X32mm GLASS FUSE/INVERTER FUSE - 1A (Pack of 10)	\N	0	0	public/uploads/images/PROTECTRON_6_35X32mm_GLASS_FUSE_INVERTER_FUSE___1A__Pack_of_10_.jpg	2025-10-30 12:19:09.470547	2025-10-30 12:19:09.470547	\N
164	7	Cave Maruti Suzuki Male-Female Stereo Coupler Harness For All Suzuki Cars.	\N	0	0	public/uploads/images/Cave_Maruti_Suzuki_Male_Female_Stereo_Coupler_Harness_For_All_Suzuki_Cars_.jpg	2025-10-30 12:19:09.653174	2025-10-30 12:19:09.653174	\N
165	29	COVERBLACK Rubber Back Cover for Infinix X6815B / Zero 5G 2021 - Transparent	\N	0	0	public/uploads/images/COVERBLACK_Rubber_Back_Cover_for_Infinix_X6815B___Zero_5G_2021___Transparent.jpg	2025-10-30 12:19:11.330727	2025-10-30 12:19:11.330727	\N
166	7	Die Hard Dual Purpose 360-Degree Rotating Mobile Car Mount Holder Stand for Windscreen, Dashboard & Table Desk with Double...	\N	0	0	public/uploads/images/Die_Hard_Dual_Purpose_360_Degree_Rotating_Mobile_Car_Mount_Holder_Stand_for_Windscreen__Dashboard___Table_Desk_with_Double___.jpg	2025-10-30 12:19:11.773687	2025-10-30 12:19:11.773687	\N
167	9	ESPtronics 4.1 Amplifier Board 12v DC Home Theater Kit Board Amplifier Circuit with Bass Boost and Treble Support TDA2030 ...	\N	0	0	public/uploads/images/ESPtronics_4_1_Amplifier_Board_12v_DC_Home_Theater_Kit_Board_Amplifier_Circuit_with_Bass_Boost_and_Treble_Support_TDA2030____.jpg	2025-10-30 12:19:12.295609	2025-10-30 12:19:12.295609	\N
168	28	WEON® Tiny Subwoofer Preamp kit with Volume Control for Tight Bass | Low Pass Filter | Bass Board | Inbuilt Gain | DC Sing...	\N	0	0	public/uploads/images/WEON___Tiny_Subwoofer_Preamp_kit_with_Volume_Control_for_Tight_Bass___Low_Pass_Filter___Bass_Board___Inbuilt_Gain___DC_Sing___.jpg	2025-10-30 12:19:12.857234	2025-10-30 12:19:12.857234	\N
169	7	jiaruixin 6 Volt Kids Ride On Car Charger, 6V Battery Charger for Kid Trax Toddler Quad Hello Kitty SUV Battery Supply Pow...	\N	0	0	public/uploads/images/jiaruixin_6_Volt_Kids_Ride_On_Car_Charger__6V_Battery_Charger_for_Kid_Trax_Toddler_Quad_Hello_Kitty_SUV_Battery_Supply_Pow___.jpg	2025-10-30 12:19:14.295825	2025-10-30 12:19:14.295825	\N
170	25	Ceuta Retails Motorcycle Phone Holder with USB Charger 360 Rotation Bike Mobile Charger Fast Charging Bike Mobile Holder (...	\N	0	0	public/uploads/images/Ceuta_Retails_Motorcycle_Phone_Holder_with_USB_Charger_360_Rotation_Bike_Mobile_Charger_Fast_Charging_Bike_Mobile_Holder_____.jpg	2025-10-30 12:19:15.100211	2025-10-30 12:19:15.100211	\N
171	8	DHRUV-PRO CA-188 Multifunction LED Inverter for Backlight, DC LED Controller Board Controller Board, 12 Connectors, LED St...	\N	0	0	public/uploads/images/DHRUV_PRO_CA_188_Multifunction_LED_Inverter_for_Backlight__DC_LED_Controller_Board_Controller_Board__12_Connectors__LED_St___.jpg	2025-10-30 12:19:15.468855	2025-10-30 12:19:15.468855	\N
172	14	xcluma M38 BLT 20M 4.2 5.0 MP3 Lossless Decoder Stereo Wireless Bluetooth Audio Receiver Board Module	\N	0	0	public/uploads/images/xcluma_M38_BLT_20M_4_2_5_0_MP3_Lossless_Decoder_Stereo_Wireless_Bluetooth_Audio_Receiver_Board_Module.jpg	2025-10-30 12:19:15.746932	2025-10-30 12:19:15.746932	\N
173	10	R.J.VON - Mount,Mobile Phone Mount Bar for RE Himalayan BS4 2017-2021 Model	\N	0	0	public/uploads/images/R_J_VON___Mount_Mobile_Phone_Mount_Bar_for_RE_Himalayan_BS4_2017_2021_Model.jpg	2025-10-30 12:19:16.17711	2025-10-30 12:19:16.17711	\N
174	25	A2D Shark Fin Shape Decorative Roof Car Antenna Black For Tata Indigo Ecs	\N	0	0	public/uploads/images/A2D_Shark_Fin_Shape_Decorative_Roof_Car_Antenna_Black_For_Tata_Indigo_Ecs.jpg	2025-10-30 12:19:17.49147	2025-10-30 12:19:17.49147	\N
175	30	Bumble Rainguard PVC Speakers Adapters for 6-6.5" Car Speaker (Pair)	\N	0	0	public/uploads/images/Bumble_Rainguard_PVC_Speakers_Adapters_for_6_6_5__Car_Speaker__Pair_.jpg	2025-10-30 12:19:17.836117	2025-10-30 12:19:17.836117	\N
176	20	Auto Pearl White Shark Fin Signal Receiver (AM/FM) Antenna Compatiable with - Verna Fluidic 4S	\N	0	0	public/uploads/images/Auto_Pearl_White_Shark_Fin_Signal_Receiver__AM_FM__Antenna_Compatiable_with___Verna_Fluidic_4S.jpg	2025-10-30 12:19:18.152726	2025-10-30 12:19:18.152726	\N
177	4	BOCXN Universal Magnet Phone Car Mount Holder for Windshield/Dashboard | Portable Pocket Sized | Lightweight | Travel Stan...	\N	0	0	public/uploads/images/BOCXN_Universal_Magnet_Phone_Car_Mount_Holder_for_Windshield_Dashboard___Portable_Pocket_Sized___Lightweight___Travel_Stan___.jpg	2025-10-30 12:19:18.435663	2025-10-30 12:19:18.435663	\N
178	10	JXL -T110 High Efficiency Dome Car Tweeter for Coaxial Car Speaker 360W MAX (Pair) Black	\N	0	0	public/uploads/images/JXL__T110_High_Efficiency_Dome_Car_Tweeter_for_Coaxial_Car_Speaker_360W_MAX__Pair__Black.jpg	2025-10-30 12:19:18.74529	2025-10-30 12:19:18.74529	\N
179	25	SPYKART Car Rearview Mirror Phone Holder 360 Degree Extendable and Retractable, Universal 360° Car Rearview Mirror Mobile ...	\N	0	0	public/uploads/images/SPYKART_Car_Rearview_Mirror_Phone_Holder_360_Degree_Extendable_and_Retractable__Universal_360___Car_Rearview_Mirror_Mobile____.jpg	2025-10-30 12:19:19.035489	2025-10-30 12:19:19.035489	\N
180	8	CAROMATIC® Replacement Antenna Rod (Light Quality) for Maruti Suzuki Swift with Two Types of Thread Screws	\N	0	0	public/uploads/images/CAROMATIC___Replacement_Antenna_Rod__Light_Quality__for_Maruti_Suzuki_Swift_with_Two_Types_of_Thread_Screws.jpg	2025-10-30 12:19:19.175205	2025-10-30 12:19:19.175205	\N
181	30	Sparx mens Sd9039g Sneakers	\N	0	0	public/uploads/images/Sparx_mens_Sd9039g_Sneakers.jpg	2025-10-30 12:19:20.357492	2025-10-30 12:19:20.357492	\N
182	4	Sparx Mens Sm-439 Sneaker	\N	0	0	public/uploads/images/Sparx_Mens_Sm_439_Sneaker.jpg	2025-10-30 12:19:20.591228	2025-10-30 12:19:20.591228	\N
183	21	crocs Unisex Adult Slate Grey/Lime Punch Bayaband Clog 205089-0GX M8W10	\N	0	0	public/uploads/images/crocs_Unisex_Adult_Slate_Grey_Lime_Punch_Bayaband_Clog_205089_0GX_M8W10.jpg	2025-10-30 12:19:20.72949	2025-10-30 12:19:20.72949	\N
184	2	crocs Unisex Adult Slate Grey/Lime Punch Bayaband Clog 205089-0GX M9W11	\N	0	0	public/uploads/images/crocs_Unisex_Adult_Slate_Grey_Lime_Punch_Bayaband_Clog_205089_0GX_M9W11.jpg	2025-10-30 12:19:20.861987	2025-10-30 12:19:20.861987	\N
185	27	crocs unisex-adult Bayaband Clog NAVY/PEPPER Clog - 9 UK Men/ 10 UK Women (M10W12) (205089-4CC)	\N	0	0	public/uploads/images/crocs_unisex_adult_Bayaband_Clog_NAVY_PEPPER_Clog___9_UK_Men__10_UK_Women__M10W12___205089_4CC_.jpg	2025-10-30 12:19:21.140263	2025-10-30 12:19:21.140263	\N
186	30	crocs Bayaband Unisex-Adult SLATEGREY/LIMEPUNCH_N Clog - 9 UK Men/ 10 UK Women (M10W12) (205089-0GX)	\N	0	0	public/uploads/images/crocs_Bayaband_Unisex_Adult_SLATEGREY_LIMEPUNCH_N_Clog___9_UK_Men__10_UK_Women__M10W12___205089_0GX_.jpg	2025-10-30 12:19:21.604949	2025-10-30 12:19:21.604949	\N
187	9	crocs unisex-adult Bayaband Clog SLATE GREY/LIME PUNCH Clog - 6 UK Men/ 7 UK Women (M7W9) (205089-0GX)	\N	0	0	public/uploads/images/crocs_unisex_adult_Bayaband_Clog_SLATE_GREY_LIME_PUNCH_Clog___6_UK_Men__7_UK_Women__M7W9___205089_0GX_.jpg	2025-10-30 12:19:21.877988	2025-10-30 12:19:21.877988	\N
188	19	crocs unisex-adult Bayaband Clog	\N	0	0	public/uploads/images/crocs_unisex_adult_Bayaband_Clog.jpg	2025-10-30 12:19:22.255137	2025-10-30 12:19:22.255137	\N
189	8	BATA Mens Boss-Slick Formal Shoes, (8516051), Black	\N	0	0	public/uploads/images/BATA_Mens_Boss_Slick_Formal_Shoes___8516051___Black.jpg	2025-10-30 12:19:22.512947	2025-10-30 12:19:22.512947	\N
190	30	crocs unisex-adult Bayaband Clog Clog	\N	0	0	public/uploads/images/crocs_unisex_adult_Bayaband_Clog_Clog.jpg	2025-10-30 12:19:22.734609	2025-10-30 12:19:22.734609	\N
191	12	Sparx Mens Sd0323g Sneakers	\N	0	0	public/uploads/images/Sparx_Mens_Sd0323g_Sneakers.jpg	2025-10-30 12:19:26.426489	2025-10-30 12:19:26.426489	\N
192	4	Sparx Mens Sd0734g Sneaker	\N	0	0	public/uploads/images/Sparx_Mens_Sd0734g_Sneaker.jpg	2025-10-30 12:19:27.705265	2025-10-30 12:19:27.705265	\N
193	1	crocs unisex-adult Bayaband Clog LEMON/WHITE Clog - 8 UK Men/ 9 UK Women (M9W11) (205089-7B0)	\N	0	0	public/uploads/images/crocs_unisex_adult_Bayaband_Clog_LEMON_WHITE_Clog___8_UK_Men__9_UK_Women__M9W11___205089_7B0_.jpg	2025-10-30 12:19:27.85342	2025-10-30 12:19:27.85342	\N
194	9	crocs Unisex-Adult Literide 360 Clog Tpk Clog	\N	0	0	public/uploads/images/crocs_Unisex_Adult_Literide_360_Clog_Tpk_Clog.jpg	2025-10-30 12:19:29.162518	2025-10-30 12:19:29.162518	\N
195	21	Hush Puppies Mens Aaron Slip on Sneaker	\N	0	0	public/uploads/images/Hush_Puppies_Mens_Aaron_Slip_on_Sneaker.jpg	2025-10-30 12:19:29.430223	2025-10-30 12:19:29.430223	\N
196	29	crocs unisex-adult Bayaband Clog LEMON/WHITE Clog - 8 UK Men/ 9 UK Women (M9W11) (205089-7B0)	\N	0	0	public/uploads/images/crocs_unisex_adult_Bayaband_Clog_LEMON_WHITE_Clog___8_UK_Men__9_UK_Women__M9W11___205089_7B0_.jpg	2025-10-30 12:19:29.709398	2025-10-30 12:19:29.709398	\N
197	13	Hush Puppies mens Robert Fisherman Fisherman Sandals	\N	0	0	public/uploads/images/Hush_Puppies_mens_Robert_Fisherman_Fisherman_Sandals.jpg	2025-10-30 12:19:30.059306	2025-10-30 12:19:30.059306	\N
198	5	crocs mens Bayaband Clog Outdoor Sandals	\N	0	0	public/uploads/images/crocs_mens_Bayaband_Clog_Outdoor_Sandals.jpg	2025-10-30 12:19:30.381394	2025-10-30 12:19:30.381394	\N
199	6	US Polo Association Men's Panal Sneakers	\N	0	0	public/uploads/images/US_Polo_Association_Men_s_Panal_Sneakers.jpg	2025-10-30 12:19:34.303701	2025-10-30 12:19:34.303701	\N
200	17	crocs unisex-adult Bayaband Clog LEMON/WHITE Clog - 8 UK Men/ 9 UK Women (M9W11) (205089-7B0)	\N	0	0	public/uploads/images/crocs_unisex_adult_Bayaband_Clog_LEMON_WHITE_Clog___8_UK_Men__9_UK_Women__M9W11___205089_7B0_.jpg	2025-10-30 12:19:35.643149	2025-10-30 12:19:35.643149	\N
201	30	dclub Nipple Covers Reusable Comfortable & Natural Invisible Adhesive Silicone Pasties for Women, Round (Skin)	\N	0	0	public/uploads/images/dclub_Nipple_Covers_Reusable_Comfortable___Natural_Invisible_Adhesive_Silicone_Pasties_for_Women__Round__Skin_.jpg	2025-10-30 12:19:36.179392	2025-10-30 12:19:36.179392	\N
202	2	YIFELY double sided tape for clothes tape for clothes Double Sided Tape for Fashion, Clothing and Body (36 Strip Pack) | A...	\N	0	0	public/uploads/images/YIFELY_double_sided_tape_for_clothes_tape_for_clothes_Double_Sided_Tape_for_Fashion__Clothing_and_Body__36_Strip_Pack____A___.jpg	2025-10-30 12:19:37.145357	2025-10-30 12:19:37.145357	\N
203	29	Jockey Women's Bikini	\N	0	0	public/uploads/images/Jockey_Women_s_Bikini.jpg	2025-10-30 12:19:37.773705	2025-10-30 12:19:37.773705	\N
204	25	Jockey Women Cotton Hipster Brief(Pack of 3)	\N	0	0	public/uploads/images/Jockey_Women_Cotton_Hipster_Brief_Pack_of_3_.jpg	2025-10-30 12:19:40.328134	2025-10-30 12:19:40.328134	\N
205	24	Izaan Mart Women's Retro Driving Rectangular Sunglasses Black Frame, Black Lens (Medium) Set of 1	\N	0	0	public/uploads/images/Izaan_Mart_Women_s_Retro_Driving_Rectangular_Sunglasses_Black_Frame__Black_Lens__Medium__Set_of_1.jpg	2025-10-30 12:19:40.753326	2025-10-30 12:19:40.753326	\N
206	7	GLAMORAS Women Camisole (Glcamisecret_Black-White-Beige_Free Size)	\N	0	0	public/uploads/images/GLAMORAS_Women_Camisole__Glcamisecret_Black_White_Beige_Free_Size_.jpg	2025-10-30 12:19:41.238124	2025-10-30 12:19:41.238124	\N
207	21	Pasties for Women 4 Pairs Nipple Covers Reusable Adhesive Silicone Covers	\N	0	0	public/uploads/images/Pasties_for_Women_4_Pairs_Nipple_Covers_Reusable_Adhesive_Silicone_Covers.jpg	2025-10-30 12:19:44.863874	2025-10-30 12:19:44.863874	\N
208	9	Sichumaria Buckle Free Elastic Belt for Women Jeans/Dresses,Sichumaria Ladies Belt for Jeans,Adjustable Belt for Women Jea...	\N	0	0	public/uploads/images/Sichumaria_Buckle_Free_Elastic_Belt_for_Women_Jeans_Dresses_Sichumaria_Ladies_Belt_for_Jeans_Adjustable_Belt_for_Women_Jea___.jpg	2025-10-30 12:19:45.383482	2025-10-30 12:19:45.383482	\N
209	15	Sanfe Flix Breast Roll -Breast Shaper & Lifter, Breathable Breast Support Boobtape, 5-meter Breast Lift Tape for Backless,...	\N	0	0	public/uploads/images/Sanfe_Flix_Breast_Roll__Breast_Shaper___Lifter__Breathable_Breast_Support_Boobtape__5_meter_Breast_Lift_Tape_for_Backless____.jpg	2025-10-30 12:19:46.240492	2025-10-30 12:19:46.240492	\N
210	4	LEOTUDE Women's Cottonblend Half Sleeve Oversized T-Shirts (Color: Orange)	\N	0	0	public/uploads/images/LEOTUDE_Women_s_Cottonblend_Half_Sleeve_Oversized_T_Shirts__Color__Orange_.jpg	2025-10-30 12:19:48.023943	2025-10-30 12:19:48.023943	\N
211	6	SHOPPY VILLA WITH SV LOGO Women Camisole (Comi-Secret_Multicolour_Free Size)	\N	0	0	public/uploads/images/SHOPPY_VILLA_WITH_SV_LOGO_Women_Camisole__Comi_Secret_Multicolour_Free_Size_.jpg	2025-10-30 12:19:48.480978	2025-10-30 12:19:48.480978	\N
212	4	Rushwak Boob Tape with 10 Nipple Pasties & 36 Fashion Tape Multipurpose Body Tape for Women Push Up & Lifting Breast Tape ...	\N	0	0	public/uploads/images/Rushwak_Boob_Tape_with_10_Nipple_Pasties___36_Fashion_Tape_Multipurpose_Body_Tape_for_Women_Push_Up___Lifting_Breast_Tape____.jpg	2025-10-30 12:19:49.167246	2025-10-30 12:19:49.167246	\N
213	14	ANNI DESIGNER Women's Cotton Blend Printed Straight Kurta with Pant (Pustak Blue)	\N	0	0	public/uploads/images/ANNI_DESIGNER_Women_s_Cotton_Blend_Printed_Straight_Kurta_with_Pant__Pustak_Blue_.jpg	2025-10-30 12:19:49.727754	2025-10-30 12:19:49.727754	\N
214	27	Sanfe Flix Cotton Nipple Covers, 10 Breathable Nipple Pasties, No Show Bra for Women, Skin Friendly, Disposable (Cotton Ni...	\N	0	0	public/uploads/images/Sanfe_Flix_Cotton_Nipple_Covers__10_Breathable_Nipple_Pasties__No_Show_Bra_for_Women__Skin_Friendly__Disposable__Cotton_Ni___.jpg	2025-10-30 12:19:50.701841	2025-10-30 12:19:50.701841	\N
215	30	Gopalvilla Women's Spandex & Nylon Waist Shapwear(SFH007_FIT to : 30 to 36)	\N	0	0	public/uploads/images/Gopalvilla_Women_s_Spandex___Nylon_Waist_Shapwear_SFH007_FIT_to___30_to_36_.jpg	2025-10-30 12:19:51.655728	2025-10-30 12:19:51.655728	\N
216	2	FIMS - Fashion is my style Bra Hook Extender-2 Hook - 3 Eye (with Extra Elastic) Save Your Bra Increase Band Length-Bra Ex...	\N	0	0	public/uploads/images/FIMS___Fashion_is_my_style_Bra_Hook_Extender_2_Hook___3_Eye__with_Extra_Elastic__Save_Your_Bra_Increase_Band_Length_Bra_Ex___.jpg	2025-10-30 12:19:52.266323	2025-10-30 12:19:52.266323	\N
217	17	Van Heusen Women Antibacterial Cotton Hipster Panty - Pack of 3	\N	0	0	public/uploads/images/Van_Heusen_Women_Antibacterial_Cotton_Hipster_Panty___Pack_of_3.jpg	2025-10-30 12:19:52.943895	2025-10-30 12:19:52.943895	\N
218	15	Vaamsi Women's Cotton Blend Printed Kurta Set with Dupatta (VKSKD1238_Blue)	\N	0	0	public/uploads/images/Vaamsi_Women_s_Cotton_Blend_Printed_Kurta_Set_with_Dupatta__VKSKD1238_Blue_.jpg	2025-10-30 12:19:53.526739	2025-10-30 12:19:53.526739	\N
219	27	FIMALIA Women's Cotton Clip-on Mock Lace Camisole Cami Secret (Free Size) - Set of 3	\N	0	0	public/uploads/images/FIMALIA_Women_s_Cotton_Clip_on_Mock_Lace_Camisole_Cami_Secret__Free_Size____Set_of_3.jpg	2025-10-30 12:19:53.951605	2025-10-30 12:19:53.951605	\N
220	8	SIRIL Women's Printed Poly Silk Saree with Blouse	\N	0	0	public/uploads/images/SIRIL_Women_s_Printed_Poly_Silk_Saree_with_Blouse.jpg	2025-10-30 12:19:54.663676	2025-10-30 12:19:54.663676	\N
221	19	QUXIS Portable High Pressure Foot Air Pump Heavy Compressor Cylinder with Pressure Gauge Floor Pump for Motorbike, for Car...	\N	0	0	public/uploads/images/QUXIS_Portable_High_Pressure_Foot_Air_Pump_Heavy_Compressor_Cylinder_with_Pressure_Gauge_Floor_Pump_for_Motorbike__for_Car___.jpg	2025-10-30 12:19:55.685704	2025-10-30 12:19:55.685704	\N
222	5	Boldfit Gym Shaker for Protein Shake Leakproof Shaker Bottles for Protein, Preworkout and Bcaa Shake, Protein Shaker Bottl...	\N	0	0	public/uploads/images/Boldfit_Gym_Shaker_for_Protein_Shake_Leakproof_Shaker_Bottles_for_Protein__Preworkout_and_Bcaa_Shake__Protein_Shaker_Bottl___.jpg	2025-10-30 12:19:56.346696	2025-10-30 12:19:56.346696	\N
223	17	Techista 2-in-1 Rechargeable - Cycle Light (3 Modes) Cycle Light and Horn/Cycle Lights Rechargeable Waterproof (140 dB) Cy...	\N	0	0	public/uploads/images/Techista_2_in_1_Rechargeable___Cycle_Light__3_Modes__Cycle_Light_and_Horn_Cycle_Lights_Rechargeable_Waterproof__140_dB__Cy___.jpg	2025-10-30 12:19:56.866416	2025-10-30 12:19:56.866416	\N
224	10	Nivia Plain Encounter Stockings (L, Black) - Polyester Blend, Unisex,Knee Length, Pack of 1 Pair	\N	0	0	public/uploads/images/Nivia_Plain_Encounter_Stockings__L__Black____Polyester_Blend__Unisex_Knee_Length__Pack_of_1_Pair.jpg	2025-10-30 12:19:57.470022	2025-10-30 12:19:57.470022	\N
225	21	Eazo Steel Multipurpose Air Pump with needle (use for Car,Bicycles,Scooters,Balls,Bikes etc)	\N	0	0	public/uploads/images/Eazo_Steel_Multipurpose_Air_Pump_with_needle__use_for_Car_Bicycles_Scooters_Balls_Bikes_etc_.jpg	2025-10-30 12:19:58.360139	2025-10-30 12:19:58.360139	\N
226	4	Gadget Deals Combo of Rechargeable Head Cycle Light and Cycle Tail Light Cycle Light led for Bicycle	\N	0	0	public/uploads/images/Gadget_Deals_Combo_of_Rechargeable_Head_Cycle_Light_and_Cycle_Tail_Light_Cycle_Light_led_for_Bicycle.jpg	2025-10-30 12:19:58.781153	2025-10-30 12:19:58.781153	\N
227	11	Lista Rechargeable Bike Horn and Light 140 DB with Super Bright 250 Lumen Light 3 Modes, Plastic	\N	0	0	public/uploads/images/Lista_Rechargeable_Bike_Horn_and_Light_140_DB_with_Super_Bright_250_Lumen_Light_3_Modes__Plastic.jpg	2025-10-30 12:19:59.386182	2025-10-30 12:19:59.386182	\N
228	24	PURSUE FASHION Premium Cotton Ankle Socks for Men and Women - Free Size, Solid Unisex Ankle Length Socks, Pack of 5 (Multi...	\N	0	0	public/uploads/images/PURSUE_FASHION_Premium_Cotton_Ankle_Socks_for_Men_and_Women___Free_Size__Solid_Unisex_Ankle_Length_Socks__Pack_of_5__Multi___.jpg	2025-10-30 12:20:00.253449	2025-10-30 12:20:00.253449	\N
229	20	Strauss Bicycle Computer Odometer Speedometer Wired Cyclocomputer, ()	\N	0	0	public/uploads/images/Strauss_Bicycle_Computer_Odometer_Speedometer_Wired_Cyclocomputer____.jpg	2025-10-30 12:20:01.91277	2025-10-30 12:20:01.91277	\N
230	4	Lista Lista002 Bicycle Silicone Saddle Seat and Cycling Cushion Pad Bike Gel Cover	\N	0	0	public/uploads/images/Lista_Lista002_Bicycle_Silicone_Saddle_Seat_and_Cycling_Cushion_Pad_Bike_Gel_Cover.jpg	2025-10-30 12:20:02.437614	2025-10-30 12:20:02.437614	\N
231	18	Strauss Bicycle Flash Tail Light with Laser, (Black)	\N	0	0	public/uploads/images/Strauss_Bicycle_Flash_Tail_Light_with_Laser___Black_.jpg	2025-10-30 12:20:02.960828	2025-10-30 12:20:02.960828	\N
232	18	Boldfit Gym Headband for Men and Women - Sports Headband for Workout & Running, Breathable, Non-Slip & Quick Drying Head B...	\N	0	0	public/uploads/images/Boldfit_Gym_Headband_for_Men_and_Women___Sports_Headband_for_Workout___Running__Breathable__Non_Slip___Quick_Drying_Head_B___.jpg	2025-10-30 12:20:03.498355	2025-10-30 12:20:03.498355	\N
233	29	DOVEAZ® Sports Water Bottle for Gym, Protein Shaker Bottle, Gallon Water Bottle (1.5 LTR) with Mixer Ball and Strainer (BP...	\N	0	0	public/uploads/images/DOVEAZ___Sports_Water_Bottle_for_Gym__Protein_Shaker_Bottle__Gallon_Water_Bottle__1_5_LTR__with_Mixer_Ball_and_Strainer__BP___.jpg	2025-10-30 12:20:04.376595	2025-10-30 12:20:04.376595	\N
234	3	Leader Scout MTB 26T Mountain Bicycle/Bike Without Gear Single Speed for Men - Sea Green, Ideal for 10 + Years, Frame Siz...	\N	0	0	public/uploads/images/Leader_Scout_MTB_26T_Mountain_Bicycle_Bike_Without_Gear_Single_Speed_for_Men___Sea_Green__Ideal_for_10___Years__Frame_Siz___.jpg	2025-10-30 12:20:06.101117	2025-10-30 12:20:06.101117	\N
235	22	AmazonBasics ABS Horn Bell for Bicycles	\N	0	0	public/uploads/images/AmazonBasics_ABS_Horn_Bell_for_Bicycles.jpg	2025-10-30 12:20:09.599972	2025-10-30 12:20:09.599972	\N
236	21	Luusa TFT-1 Tricycle Plug N Play Kids / Baby Tricycle with Parental Control, Cushion seat and Safety Guard Rail for Boys /...	\N	0	0	public/uploads/images/Luusa_TFT_1_Tricycle_Plug_N_Play_Kids___Baby_Tricycle_with_Parental_Control__Cushion_seat_and_Safety_Guard_Rail_for_Boys_____.jpg	2025-10-30 12:20:10.126802	2025-10-30 12:20:10.126802	\N
237	17	Luusa TFT RX-500 Plug N Play Kids/Baby Tricycle With Parental Control, Cushion Seat And Seat Belt For 12 Months To 48 Mont...	\N	0	0	public/uploads/images/Luusa_TFT_RX_500_Plug_N_Play_Kids_Baby_Tricycle_With_Parental_Control__Cushion_Seat_And_Seat_Belt_For_12_Months_To_48_Mont___.jpg	2025-10-30 12:20:11.24745	2025-10-30 12:20:11.24745	\N
238	21	SignoraWare Charger Stainless Steel Protein Shaker Bottle for Pre-Post Workout | Water Bottle | Leakproof with Knob (750ml...	\N	0	0	public/uploads/images/SignoraWare_Charger_Stainless_Steel_Protein_Shaker_Bottle_for_Pre_Post_Workout___Water_Bottle___Leakproof_with_Knob__750ml___.jpg	2025-10-30 12:20:11.588622	2025-10-30 12:20:11.588622	\N
239	21	Strauss Bicycle Bottle Holder (Black)	\N	0	0	public/uploads/images/Strauss_Bicycle_Bottle_Holder__Black_.jpg	2025-10-30 12:20:11.93468	2025-10-30 12:20:11.93468	\N
240	10	Gadget Deals 2-in-1 Rechargeable Cycle Light and Horn with Cycle Tail Light LED Cycle Light for Bicycle Front Rear Light C...	\N	0	0	public/uploads/images/Gadget_Deals_2_in_1_Rechargeable_Cycle_Light_and_Horn_with_Cycle_Tail_Light_LED_Cycle_Light_for_Bicycle_Front_Rear_Light_C___.jpg	2025-10-30 12:20:12.279372	2025-10-30 12:20:12.279372	\N
241	22	MuscleBlaze Beginner's Whey Protein (Chocolate, 1 kg / 2.2 lb) No Added Sugar, Faster Muscle Recovery & Improved Strength	\N	0	0	public/uploads/images/MuscleBlaze_Beginner_s_Whey_Protein__Chocolate__1_kg___2_2_lb__No_Added_Sugar__Faster_Muscle_Recovery___Improved_Strength.jpg	2025-10-30 12:20:12.412791	2025-10-30 12:20:12.412791	\N
242	6	Endura Mass Weight Gainer - 500 g (Chocolate)	\N	0	0	public/uploads/images/Endura_Mass_Weight_Gainer___500_g__Chocolate_.jpg	2025-10-30 12:20:12.5347	2025-10-30 12:20:12.5347	\N
243	25	Neuherbs Skin Collagen, 210g | Collagen Supplement for Women and Men with Biotin, Vitamin C, E, Antioxidant blend ,For Glo...	\N	0	0	public/uploads/images/Neuherbs_Skin_Collagen__210g___Collagen_Supplement_for_Women_and_Men_with_Biotin__Vitamin_C__E__Antioxidant_blend__For_Glo___.jpg	2025-10-30 12:20:12.671931	2025-10-30 12:20:12.671931	\N
244	6	Carbamide Forte Melatonin Gummies 10mg for Better Sleep | Sleep Supplement - 60 Veg Gummies	\N	0	0	public/uploads/images/Carbamide_Forte_Melatonin_Gummies_10mg_for_Better_Sleep___Sleep_Supplement___60_Veg_Gummies.jpg	2025-10-30 12:20:13.341177	2025-10-30 12:20:13.341177	\N
245	5	Carbamide Forte Multivitamin (100 Veg Tablets) for Women with 43 Ingredients	\N	0	0	public/uploads/images/Carbamide_Forte_Multivitamin__100_Veg_Tablets__for_Women_with_43_Ingredients.jpg	2025-10-30 12:20:13.564784	2025-10-30 12:20:13.564784	\N
246	5	Follihair New Nutraceutical Pack of 30N Tablets Bottle	\N	0	0	public/uploads/images/Follihair_New_Nutraceutical_Pack_of_30N_Tablets_Bottle.jpg	2025-10-30 12:20:13.757771	2025-10-30 12:20:13.757771	\N
247	23	Fast&Up Creatine Monohydrate (Pack of 250 gms Powder, 83 Servings, Unflavored), Helps Sustain Longer Workout, Muscle Repai...	\N	0	0	public/uploads/images/Fast_Up_Creatine_Monohydrate__Pack_of_250_gms_Powder__83_Servings__Unflavored___Helps_Sustain_Longer_Workout__Muscle_Repai___.jpg	2025-10-30 12:20:13.901611	2025-10-30 12:20:13.901611	\N
248	23	UPAKARMA Ayurveda Pure and Natural Shilajit/Shilajeet Resin 15g - Pack of 1	\N	0	0	public/uploads/images/UPAKARMA_Ayurveda_Pure_and_Natural_Shilajit_Shilajeet_Resin_15g___Pack_of_1.jpg	2025-10-30 12:20:14.041359	2025-10-30 12:20:14.041359	\N
249	11	Kapiva Dia Free Juice -(2L) | For Holistic Diabetes Care | Amla, Karela, Jamun, Guduchi & 7 More - Super Saver Pack of 2	\N	0	0	public/uploads/images/Kapiva_Dia_Free_Juice___2L____For_Holistic_Diabetes_Care___Amla__Karela__Jamun__Guduchi___7_More___Super_Saver_Pack_of_2.jpg	2025-10-30 12:20:14.182197	2025-10-30 12:20:14.182197	\N
250	24	Baidyanath Vansaar Triphala Juice, 1l | Helps Weight Management | Constipation Relief | 100% Herbal Juice made with organi...	\N	0	0	public/uploads/images/Baidyanath_Vansaar_Triphala_Juice__1l___Helps_Weight_Management___Constipation_Relief___100__Herbal_Juice_made_with_organi___.jpg	2025-10-30 12:20:14.342524	2025-10-30 12:20:14.342524	\N
251	20	HERBALIFE Weight Loss Combo (Formula 1 Kulfi Flavor, shake mate, protein powder & Afresh Energy Drink Lemon Flavor (1250 GM)	\N	0	0	public/uploads/images/HERBALIFE_Weight_Loss_Combo__Formula_1_Kulfi_Flavor__shake_mate__protein_powder___Afresh_Energy_Drink_Lemon_Flavor__1250_GM_.jpg	2025-10-30 12:20:14.516362	2025-10-30 12:20:14.516362	\N
252	22	Cadbury Bournvita Chocolate Health Drink 1.5KG container (2 x 750g)	\N	0	0	public/uploads/images/Cadbury_Bournvita_Chocolate_Health_Drink_1_5KG_container__2_x_750g_.jpg	2025-10-30 12:20:14.723346	2025-10-30 12:20:14.723346	\N
253	7	Trivang by Vedrisi Pure Original Himalayan Shilajit/Shilajeet Resin 100% Natural Resin 20G Pack	\N	0	0	public/uploads/images/Trivang_by_Vedrisi_Pure_Original_Himalayan_Shilajit_Shilajeet_Resin_100__Natural_Resin_20G_Pack.jpg	2025-10-30 12:20:14.861588	2025-10-30 12:20:14.861588	\N
254	24	Pediasure Complete Balanced Nutritional Supplement to Help Kids Grow - Pack of 2 kg powder (Vanilla) - Box, Blue	\N	0	0	public/uploads/images/Pediasure_Complete_Balanced_Nutritional_Supplement_to_Help_Kids_Grow___Pack_of_2_kg_powder__Vanilla____Box__Blue.jpg	2025-10-30 12:20:15.144817	2025-10-30 12:20:15.144817	\N
255	27	herbalife F 1 Mango F 3 Protein Powder And Afresh Lemon	\N	0	0	public/uploads/images/herbalife_F_1_Mango_F_3_Protein_Powder_And_Afresh_Lemon.jpg	2025-10-30 12:20:15.295205	2025-10-30 12:20:15.295205	\N
256	13	Pediasure Complete Balanced Nutritional Supplement to Help Kids Grow - Pack of 2 kg Powder(Chocolate) Box, Purple	\N	0	0	public/uploads/images/Pediasure_Complete_Balanced_Nutritional_Supplement_to_Help_Kids_Grow___Pack_of_2_kg_Powder_Chocolate__Box__Purple.jpg	2025-10-30 12:20:15.457791	2025-10-30 12:20:15.457791	\N
257	12	MuscleBlaze Omega 3 Fish Oil Gold 1250mg, 60 Omega 3 Fish Oil Capsules, Triple Strength Formula (560mg EPA & 400mg DHA)	\N	0	0	public/uploads/images/MuscleBlaze_Omega_3_Fish_Oil_Gold_1250mg__60_Omega_3_Fish_Oil_Capsules__Triple_Strength_Formula__560mg_EPA___400mg_DHA_.jpg	2025-10-30 12:20:15.739111	2025-10-30 12:20:15.739111	\N
258	11	Pediasure Zero Sucrose Complete Balanced Nutrition to Help Kids Grow - 400 gm Vanilla, Purple, (Pediasure Zero Sugar)	\N	0	0	public/uploads/images/Pediasure_Zero_Sucrose_Complete_Balanced_Nutrition_to_Help_Kids_Grow___400_gm_Vanilla__Purple___Pediasure_Zero_Sugar_.jpg	2025-10-30 12:20:17.181865	2025-10-30 12:20:17.181865	\N
259	20	Himalayan Organics Plant Based Vitamin B-12 | Natural Wheat Grass, Moringa, Alfalfa | Boost Energy Level | Good For Nervou...	\N	0	0	public/uploads/images/Himalayan_Organics_Plant_Based_Vitamin_B_12___Natural_Wheat_Grass__Moringa__Alfalfa___Boost_Energy_Level___Good_For_Nervou___.jpg	2025-10-30 12:20:17.527576	2025-10-30 12:20:17.527576	\N
260	30	NAKPRO Perform Whey Protein Concentrate | 23g Protein, 5.05g BCAA per Serving | Muscle Recovery Workout Drink, Lean Muscle...	\N	0	0	public/uploads/images/NAKPRO_Perform_Whey_Protein_Concentrate___23g_Protein__5_05g_BCAA_per_Serving___Muscle_Recovery_Workout_Drink__Lean_Muscle___.jpg	2025-10-30 12:20:17.946496	2025-10-30 12:20:17.946496	\N
261	15	Dog Shampoo & Puppy Shampoo - Naturally Organic Dog Shampoo for Smelly Dogs Grooming Products for Dogs, Deshedding Shampoo...	\N	0	0	public/uploads/images/Dog_Shampoo___Puppy_Shampoo___Naturally_Organic_Dog_Shampoo_for_Smelly_Dogs_Grooming_Products_for_Dogs__Deshedding_Shampoo___.jpg	2025-10-30 12:20:18.073352	2025-10-30 12:20:18.073352	\N
262	18	QIQI® Dog Bath Brush Body Scrubber Shampoo Dispenser Tick Remover for Shower Bathing and Shedding Soft Silicone Bristles B...	\N	0	0	public/uploads/images/QIQI___Dog_Bath_Brush_Body_Scrubber_Shampoo_Dispenser_Tick_Remover_for_Shower_Bathing_and_Shedding_Soft_Silicone_Bristles_B___.jpg	2025-10-30 12:20:18.207378	2025-10-30 12:20:18.207378	\N
263	21	Foodie Puppies Anti-Bacterial Pet Wet Wipes for Dogs, Puppies, & Pets with Fresh Apple Scent 6"x 8" - Pack of 100 Wipes |(...	\N	0	0	public/uploads/images/Foodie_Puppies_Anti_Bacterial_Pet_Wet_Wipes_for_Dogs__Puppies____Pets_with_Fresh_Apple_Scent_6_x_8____Pack_of_100_Wipes______.jpg	2025-10-30 12:20:18.358427	2025-10-30 12:20:18.358427	\N
264	20	MS Pet House Rawhide Dog Chew Bone For Young Dogs, Beef Flavor (3 Inches Pack of 36 Bones)	\N	0	0	public/uploads/images/MS_Pet_House_Rawhide_Dog_Chew_Bone_For_Young_Dogs__Beef_Flavor__3_Inches_Pack_of_36_Bones_.jpg	2025-10-30 12:20:18.520016	2025-10-30 12:20:18.520016	\N
265	27	Pedigree PRO Adult Dry Dog Food for Large Breed Active Dog, 3kg Pack	\N	0	0	public/uploads/images/Pedigree_PRO_Adult_Dry_Dog_Food_for_Large_Breed_Active_Dog__3kg_Pack.jpg	2025-10-30 12:20:18.759546	2025-10-30 12:20:18.759546	\N
266	18	Royal Canin Labrador Pellet Adult Dog Food, Meat Flavor, 3 Kg	\N	0	0	public/uploads/images/Royal_Canin_Labrador_Pellet_Adult_Dog_Food__Meat_Flavor__3_Kg.jpg	2025-10-30 12:20:18.9582	2025-10-30 12:20:18.9582	\N
267	7	PETLICIOUS & MORE Adult Natural Twisted Rawhide Chew Sticks For Dog, Beef (1000 Gm)	\N	0	0	public/uploads/images/PETLICIOUS___MORE_Adult_Natural_Twisted_Rawhide_Chew_Sticks_For_Dog__Beef__1000_Gm_.jpg	2025-10-30 12:20:19.145765	2025-10-30 12:20:19.145765	\N
268	12	Peggy 11 Adjustable Pet Feeder Raised Dog Food Bowl, Water Bowls, Dog Feeding Station H-Base Double Bowl Stand Two Stainle...	\N	0	0	public/uploads/images/Peggy_11_Adjustable_Pet_Feeder_Raised_Dog_Food_Bowl__Water_Bowls__Dog_Feeding_Station_H_Base_Double_Bowl_Stand_Two_Stainle___.jpg	2025-10-30 12:20:19.311219	2025-10-30 12:20:19.311219	\N
269	13	Medfly Healthcare Defender Plus Dewormer for Dogs Of All Life Stages (10 Tablets)	\N	0	0	public/uploads/images/Medfly_Healthcare_Defender_Plus_Dewormer_for_Dogs_Of_All_Life_Stages__10_Tablets_.jpg	2025-10-30 12:20:19.459822	2025-10-30 12:20:19.459822	\N
270	28	AmazonBasics Two Door Top Load Pet Kennel (23-inch)	\N	0	0	public/uploads/images/AmazonBasics_Two_Door_Top_Load_Pet_Kennel__23_inch_.jpg	2025-10-30 12:20:19.674774	2025-10-30 12:20:19.674774	\N
271	19	Drools Absolute Calcium Tablet- Dog Supplement, 50 Pieces	\N	0	0	public/uploads/images/Drools_Absolute_Calcium_Tablet__Dog_Supplement__50_Pieces.jpg	2025-10-30 12:20:19.840645	2025-10-30 12:20:19.840645	\N
272	23	24x7 eMall Dog K9 Police Dog Harness Vest with Hook and Loop Straps and Handle and Adjustable (XL- 28-38 Inch Girth, Black)	\N	0	0	public/uploads/images/24x7_eMall_Dog_K9_Police_Dog_Harness_Vest_with_Hook_and_Loop_Straps_and_Handle_and_Adjustable__XL__28_38_Inch_Girth__Black_.jpg	2025-10-30 12:20:20.952901	2025-10-30 12:20:20.952901	\N
273	13	Petology Professional Automatic Rechargeable Pet Hair Trimmer with Extra Battery for Dogs, Multicolor	\N	0	0	public/uploads/images/Petology_Professional_Automatic_Rechargeable_Pet_Hair_Trimmer_with_Extra_Battery_for_Dogs__Multicolor.jpg	2025-10-30 12:20:21.135254	2025-10-30 12:20:21.135254	\N
274	18	Drools Focus Puppy Super Premium Dry Dog Food, Chicken Flavor, 4kg	\N	0	0	public/uploads/images/Drools_Focus_Puppy_Super_Premium_Dry_Dog_Food__Chicken_Flavor__4kg.jpg	2025-10-30 12:20:21.312408	2025-10-30 12:20:21.312408	\N
275	16	Foodie Puppies Natural Latex Rubber Squeaky Ball Dog Toy - (Claw Ball) Small to Medium Dogs & Puppy | Durable, Cute Puppy ...	\N	0	0	public/uploads/images/Foodie_Puppies_Natural_Latex_Rubber_Squeaky_Ball_Dog_Toy____Claw_Ball__Small_to_Medium_Dogs___Puppy___Durable__Cute_Puppy____.jpg	2025-10-30 12:20:21.4629	2025-10-30 12:20:21.4629	\N
276	21	AmazonBasics Pet Training Pads with Leak-Proof Quick-Dry Design, for Small Dogs and Puppies, Regular, 100 Count	\N	0	0	public/uploads/images/AmazonBasics_Pet_Training_Pads_with_Leak_Proof_Quick_Dry_Design__for_Small_Dogs_and_Puppies__Regular__100_Count.jpg	2025-10-30 12:20:21.581813	2025-10-30 12:20:21.581813	\N
277	1	Meat Up 100% Veg Dry Adult Dog Food, Vegetable Flavor, 3kg (Buy 1 Get 1 Free)	\N	0	0	public/uploads/images/Meat_Up_100__Veg_Dry_Adult_Dog_Food__Vegetable_Flavor__3kg__Buy_1_Get_1_Free_.jpg	2025-10-30 12:20:21.714772	2025-10-30 12:20:21.714772	\N
278	16	Purepet Chicken & Veg Puppy Dry Dog Food , 10kg	\N	0	0	public/uploads/images/Purepet_Chicken___Veg_Puppy_Dry_Dog_Food___10kg.jpg	2025-10-30 12:20:22.393382	2025-10-30 12:20:22.393382	\N
279	29	Neville Pet Hair Remover - Best dog accessories for puppy - dog hair remover - Lint Remover Roller for dog Fur - Dog & Cat...	\N	0	0	public/uploads/images/Neville_Pet_Hair_Remover___Best_dog_accessories_for_puppy___dog_hair_remover___Lint_Remover_Roller_for_dog_Fur___Dog___Cat___.jpg	2025-10-30 12:20:22.524214	2025-10-30 12:20:22.524214	\N
280	25	Pedigree Dry Dog Food for Puppy, Meat & Milk Flavour, 20kg Pack	\N	0	0	public/uploads/images/Pedigree_Dry_Dog_Food_for_Puppy__Meat___Milk_Flavour__20kg_Pack.jpg	2025-10-30 12:20:22.673667	2025-10-30 12:20:22.673667	\N
281	10	LAKMÉ Face It Compact, Marble, 9 g	\N	0	0	public/uploads/images/LAKM___Face_It_Compact__Marble__9_g.jpg	2025-10-30 12:20:22.804902	2025-10-30 12:20:22.804902	\N
282	10	Colorbar cosmetics Intensely Rich Kajal-Creatively, Black, 0.30 g	\N	0	0	public/uploads/images/Colorbar_cosmetics_Intensely_Rich_Kajal_Creatively__Black__0_30_g.jpg	2025-10-30 12:20:23.033759	2025-10-30 12:20:23.033759	\N
283	20	Swiss Beauty Bold Matte Lipliner Pencil Set | Long Stay | Smudge Free | Waterproof | Creamy Lip Liner Pencil| Multi Color,...	\N	0	0	public/uploads/images/Swiss_Beauty_Bold_Matte_Lipliner_Pencil_Set___Long_Stay___Smudge_Free___Waterproof___Creamy_Lip_Liner_Pencil__Multi_Color____.jpg	2025-10-30 12:20:23.153421	2025-10-30 12:20:23.153421	\N
284	28	Lakme Eyebrow Pencil, Black, 2 g	\N	0	0	public/uploads/images/Lakme_Eyebrow_Pencil__Black__2_g.jpg	2025-10-30 12:20:23.285798	2025-10-30 12:20:23.285798	\N
285	4	Just Herbs Ayurvedic Liquid Lipstick Kit Set of 5 with Long Lasting, Hydrating & Lightweight Lip Colour, Nudes & Browns - ...	\N	0	0	public/uploads/images/Just_Herbs_Ayurvedic_Liquid_Lipstick_Kit_Set_of_5_with_Long_Lasting__Hydrating___Lightweight_Lip_Colour__Nudes___Browns______.jpg	2025-10-30 12:20:23.48013	2025-10-30 12:20:23.48013	\N
286	2	Maybelline New York Eyeliner Glossy Finish, Intense Colour, Long-lasting, 36Hr wear, Lasting Drama Gel Eyeliner,2.5g Black	\N	0	0	public/uploads/images/Maybelline_New_York_Eyeliner_Glossy_Finish__Intense_Colour__Long_lasting__36Hr_wear__Lasting_Drama_Gel_Eyeliner_2_5g_Black.jpg	2025-10-30 12:20:23.773002	2025-10-30 12:20:23.773002	\N
287	26	Lakmé 9 To 5 Flawless Matte Complexion Compact Powder, Melon, Absorbs Oil, Conceals & Gives Radiant Skin - All Day Matte F...	\N	0	0	public/uploads/images/Lakm___9_To_5_Flawless_Matte_Complexion_Compact_Powder__Melon__Absorbs_Oil__Conceals___Gives_Radiant_Skin___All_Day_Matte_F___.jpg	2025-10-30 12:20:24.001896	2025-10-30 12:20:24.001896	\N
288	1	Jaquline USA Onestroke Super Black Kajal Twin Pack, Smudge Proof, Water Proof, Black, Matte Finish (Pack Of 2)	\N	0	0	public/uploads/images/Jaquline_USA_Onestroke_Super_Black_Kajal_Twin_Pack__Smudge_Proof__Water_Proof__Black__Matte_Finish__Pack_Of_2_.jpg	2025-10-30 12:20:24.210391	2025-10-30 12:20:24.210391	\N
289	11	The Derma Co 2% Niacinamide Hydrating BB Cream with SPF 30 PA++ Enriched with 1% Hyaluronic Acid Complex & Aquaxyl™ - 30 g	\N	0	0	public/uploads/images/The_Derma_Co_2__Niacinamide_Hydrating_BB_Cream_with_SPF_30_PA___Enriched_with_1__Hyaluronic_Acid_Complex___Aquaxyl______30_g.jpg	2025-10-30 12:20:24.442211	2025-10-30 12:20:24.442211	\N
290	26	LAKMÉ Eyeconic Kajal, 0.35g, Deep Black New Matte Finish	\N	0	0	public/uploads/images/LAKM___Eyeconic_Kajal__0_35g__Deep_Black_New_Matte_Finish.jpg	2025-10-30 12:20:24.697262	2025-10-30 12:20:24.697262	\N
291	4	Wet n Wild Lipstick, Mocha (Matte)	\N	0	0	public/uploads/images/Wet_n_Wild_Lipstick__Mocha__Matte_.jpg	2025-10-30 12:20:24.807541	2025-10-30 12:20:24.807541	\N
292	12	MyGlamm Super Serum BB Cream - 201 Pine - 15gm | BB Cream with SPF 50 & Hyaluronic Acid | 24 Hr Long Lasting & Hydrating	\N	0	0	public/uploads/images/MyGlamm_Super_Serum_BB_Cream___201_Pine___15gm___BB_Cream_with_SPF_50___Hyaluronic_Acid___24_Hr_Long_Lasting___Hydrating.jpg	2025-10-30 12:20:24.915083	2025-10-30 12:20:24.915083	\N
293	30	Pond's Natural Glow Face Powder, Pink Glow - 30G	\N	0	0	public/uploads/images/Pond_s_Natural_Glow_Face_Powder__Pink_Glow___30G.jpg	2025-10-30 12:20:25.025133	2025-10-30 12:20:25.025133	\N
294	14	MINISO Synthetic Bristle Makeup Brush Set- Pink, 7 Piece	\N	0	0	public/uploads/images/MINISO_Synthetic_Bristle_Makeup_Brush_Set__Pink__7_Piece.jpg	2025-10-30 12:20:25.154391	2025-10-30 12:20:25.154391	\N
295	3	URBANMAC Blush Brush for Makeup, Foundation Brush for Face Blush Liquid Powder Foundation Blusher Brush for Blending Liqui...	\N	0	0	public/uploads/images/URBANMAC_Blush_Brush_for_Makeup__Foundation_Brush_for_Face_Blush_Liquid_Powder_Foundation_Blusher_Brush_for_Blending_Liqui___.jpg	2025-10-30 12:20:25.266311	2025-10-30 12:20:25.266311	\N
296	14	MyGlamm POPxo Makeup Collection No Drama, Mini Lip Kit Lipstick, Nude Lipstick, Crème Finish, Paraben Free, Long Lasting F...	\N	0	0	public/uploads/images/MyGlamm_POPxo_Makeup_Collection_No_Drama__Mini_Lip_Kit_Lipstick__Nude_Lipstick__Cr__me_Finish__Paraben_Free__Long_Lasting_F___.jpg	2025-10-30 12:20:25.383603	2025-10-30 12:20:25.383603	\N
297	16	Love Earth Lip Tint & Cheek Tint Multipot-Be The Change With Richness Of Jojoba Oil And Vitamin E For Lips, Eyelids & Chee...	\N	0	0	public/uploads/images/Love_Earth_Lip_Tint___Cheek_Tint_Multipot_Be_The_Change_With_Richness_Of_Jojoba_Oil_And_Vitamin_E_For_Lips__Eyelids___Chee___.jpg	2025-10-30 12:20:25.618525	2025-10-30 12:20:25.618525	\N
298	9	Lakme Insta Eye Liner, Black Semi_Matte Finish, Water Resistant, Long-Lasting, 9 Ml	\N	0	0	public/uploads/images/Lakme_Insta_Eye_Liner__Black_Semi_Matte_Finish__Water_Resistant__Long_Lasting__9_Ml.jpg	2025-10-30 12:20:25.752832	2025-10-30 12:20:25.752832	\N
299	9	Swiss Beauty Real MakeUp Base Hightlighting Primer| Skin-hydrating Poreless Primer with Natural Glow finish for Face makeu...	\N	0	0	public/uploads/images/Swiss_Beauty_Real_MakeUp_Base_Hightlighting_Primer__Skin_hydrating_Poreless_Primer_with_Natural_Glow_finish_for_Face_makeu___.jpg	2025-10-30 12:20:25.879177	2025-10-30 12:20:25.879177	\N
300	5	Plum Naturstudio All-Day-Wear Kohl Kajal, Matte Finish Black Brilliance With Free Sharpener, Smudge-Proof, Waterproof, 2-I...	\N	0	0	public/uploads/images/Plum_Naturstudio_All_Day_Wear_Kohl_Kajal__Matte_Finish_Black_Brilliance_With_Free_Sharpener__Smudge_Proof__Waterproof__2_I___.jpg	2025-10-30 12:20:26.848351	2025-10-30 12:20:26.848351	\N
301	1	LookMark Men's Poly Cotton Digital Printed Stitched Half Sleeve Shirt	\N	0	0	public/uploads/images/LookMark_Men_s_Poly_Cotton_Digital_Printed_Stitched_Half_Sleeve_Shirt.jpg	2025-10-30 12:20:26.970253	2025-10-30 12:20:26.970253	\N
302	8	Lyriq Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt	\N	0	0	public/uploads/images/Lyriq_Casual_Shirt_for_Men___Shirt_for_Men___Men_Stylish_Shirt____Men_Printed_Shirt.jpg	2025-10-30 12:20:27.0961	2025-10-30 12:20:27.0961	\N
303	22	Allen Solly Men's Slim Fit Shirt	\N	0	0	public/uploads/images/Allen_Solly_Men_s_Slim_Fit_Shirt.jpg	2025-10-30 12:20:27.22948	2025-10-30 12:20:27.22948	\N
304	28	Dennis Lingo Men's Solid Slim Fit Cotton Casual Shirt with Spread Collar & Full Sleeves	\N	0	0	public/uploads/images/Dennis_Lingo_Men_s_Solid_Slim_Fit_Cotton_Casual_Shirt_with_Spread_Collar___Full_Sleeves.jpg	2025-10-30 12:20:27.344346	2025-10-30 12:20:27.344346	\N
305	2	Lymio Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt (Shed Floral)	\N	0	0	public/uploads/images/Lymio_Casual_Shirt_for_Men___Shirt_for_Men___Men_Stylish_Shirt____Men_Printed_Shirt__Shed_Floral_.jpg	2025-10-30 12:20:30.676356	2025-10-30 12:20:30.676356	\N
377	7	OnePlus 80 cm (32 inches) Y Series HD Ready Smart Android LED TV 32 Y1S (Black)	\N	0	0	public/uploads/images/OnePlus_80_cm__32_inches__Y_Series_HD_Ready_Smart_Android_LED_TV_32_Y1S__Black_.jpg	2025-10-30 12:21:01.193921	2025-10-30 12:21:01.193921	\N
306	7	Lymio Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt (Patta)	\N	0	0	public/uploads/images/Lymio_Casual_Shirt_for_Men___Shirt_for_Men___Men_Stylish_Shirt____Men_Printed_Shirt__Patta_.jpg	2025-10-30 12:20:32.920222	2025-10-30 12:20:32.920222	\N
307	24	Dennis Lingo Men's Solid Slim Fit Casual Shirt	\N	0	0	public/uploads/images/Dennis_Lingo_Men_s_Solid_Slim_Fit_Casual_Shirt.jpg	2025-10-30 12:20:34.282941	2025-10-30 12:20:34.282941	\N
308	26	Dennis Lingo Men's Checkered Slim Fit Cotton Casual Shirt	\N	0	0	public/uploads/images/Dennis_Lingo_Men_s_Checkered_Slim_Fit_Cotton_Casual_Shirt.jpg	2025-10-30 12:20:34.616012	2025-10-30 12:20:34.616012	\N
309	7	Lymio Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt (Karrey)	\N	0	0	public/uploads/images/Lymio_Casual_Shirt_for_Men___Shirt_for_Men___Men_Stylish_Shirt____Men_Printed_Shirt__Karrey_.jpg	2025-10-30 12:20:34.793466	2025-10-30 12:20:34.793466	\N
310	24	Lymio Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt (Mistry)	\N	0	0	public/uploads/images/Lymio_Casual_Shirt_for_Men___Shirt_for_Men___Men_Stylish_Shirt____Men_Printed_Shirt__Mistry_.jpg	2025-10-30 12:20:34.929065	2025-10-30 12:20:34.929065	\N
311	20	GUSTAVE Men's Shirt Stays Adjustable Elastic Shirt Garters with Locking Non-Slip Clips	\N	0	0	public/uploads/images/GUSTAVE_Men_s_Shirt_Stays_Adjustable_Elastic_Shirt_Garters_with_Locking_Non_Slip_Clips.jpg	2025-10-30 12:20:35.065695	2025-10-30 12:20:35.065695	\N
312	19	Amazon Brand - Inkast Denim Co. Men Casual Shirt	\N	0	0	public/uploads/images/Amazon_Brand___Inkast_Denim_Co__Men_Casual_Shirt.jpg	2025-10-30 12:20:35.217521	2025-10-30 12:20:35.217521	\N
313	12	Lyriq Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt	\N	0	0	public/uploads/images/Lyriq_Casual_Shirt_for_Men___Shirt_for_Men___Men_Stylish_Shirt____Men_Printed_Shirt.jpg	2025-10-30 12:20:35.416606	2025-10-30 12:20:35.416606	\N
314	7	Dennis Lingo Men's Cotton Buffalo Check Slim Fit Casual Shirt with Pocket, Full Sleeve Shirt for Formal & Casual Wear	\N	0	0	public/uploads/images/Dennis_Lingo_Men_s_Cotton_Buffalo_Check_Slim_Fit_Casual_Shirt_with_Pocket__Full_Sleeve_Shirt_for_Formal___Casual_Wear.jpg	2025-10-30 12:20:35.561348	2025-10-30 12:20:35.561348	\N
315	14	Diverse Men's Regular Fit Formal Shirt	\N	0	0	public/uploads/images/Diverse_Men_s_Regular_Fit_Formal_Shirt.jpg	2025-10-30 12:20:35.731418	2025-10-30 12:20:35.731418	\N
316	10	U-TURN Men's Cotton Solid Formal/Semi Formal Shirt	\N	0	0	public/uploads/images/U_TURN_Men_s_Cotton_Solid_Formal_Semi_Formal_Shirt.jpg	2025-10-30 12:20:35.883785	2025-10-30 12:20:35.883785	\N
317	17	Dennis Lingo Men's Shirt	\N	0	0	public/uploads/images/Dennis_Lingo_Men_s_Shirt.jpg	2025-10-30 12:20:36.019591	2025-10-30 12:20:36.019591	\N
318	3	UNIBLISS Men's Casual Shirt Printed Rayon Halfsleeve	\N	0	0	public/uploads/images/UNIBLISS_Men_s_Casual_Shirt_Printed_Rayon_Halfsleeve.jpg	2025-10-30 12:20:36.15659	2025-10-30 12:20:36.15659	\N
319	29	Miraan Men's Long Sleeve Casual Denim Shirt (SIGDENIM)	\N	0	0	public/uploads/images/Miraan_Men_s_Long_Sleeve_Casual_Denim_Shirt__SIGDENIM_.jpg	2025-10-30 12:20:36.307799	2025-10-30 12:20:36.307799	\N
320	27	Dennis Lingo Men Casual Shirts	\N	0	0	public/uploads/images/Dennis_Lingo_Men_Casual_Shirts.jpg	2025-10-30 12:20:36.484124	2025-10-30 12:20:36.484124	\N
321	28	BATA Women's Kafi Slipper	\N	0	0	public/uploads/images/BATA_Women_s_Kafi_Slipper.jpg	2025-10-30 12:20:36.623513	2025-10-30 12:20:36.623513	\N
322	14	DOCTOR EXTRA SOFT Doctor Ortho Slippers for Women.	\N	0	0	public/uploads/images/DOCTOR_EXTRA_SOFT_Doctor_Ortho_Slippers_for_Women_.jpg	2025-10-30 12:20:36.760238	2025-10-30 12:20:36.760238	\N
323	13	BATA womens Ortho Comfit Ladies Flip-Flops	\N	0	0	public/uploads/images/BATA_womens_Ortho_Comfit_Ladies_Flip_Flops.jpg	2025-10-30 12:20:38.011457	2025-10-30 12:20:38.011457	\N
324	6	Campus Women's Alexa Running Shoes	\N	0	0	public/uploads/images/Campus_Women_s_Alexa_Running_Shoes.jpg	2025-10-30 12:20:40.27713	2025-10-30 12:20:40.27713	\N
325	14	ASIAN Women's Trendy-21 Casual Sneaker Colour Changing Shoes with Extra Cushion Lightwight Lace-Up Shoes for Women's & Girl's	\N	0	0	public/uploads/images/ASIAN_Women_s_Trendy_21_Casual_Sneaker_Colour_Changing_Shoes_with_Extra_Cushion_Lightwight_Lace_Up_Shoes_for_Women_s___Girl_s.jpg	2025-10-30 12:20:41.556108	2025-10-30 12:20:41.556108	\N
326	3	BATA womens Ortho Lds Slipper	\N	0	0	public/uploads/images/BATA_womens_Ortho_Lds_Slipper.jpg	2025-10-30 12:20:41.751453	2025-10-30 12:20:41.751453	\N
327	28	Daily Use Slippers For Women/Bathroom Slippers/Home Slippers/All day wear FL-427	\N	0	0	public/uploads/images/Daily_Use_Slippers_For_Women_Bathroom_Slippers_Home_Slippers_All_day_wear_FL_427.jpg	2025-10-30 12:20:41.889609	2025-10-30 12:20:41.889609	\N
328	28	Sichumaria Anti-Wrinkle Shoes Flod Protectors Toe Box Defloder Shoes Flod Guards for Sneaker and Casual Shoes Soft Materia...	\N	0	0	public/uploads/images/Sichumaria_Anti_Wrinkle_Shoes_Flod_Protectors_Toe_Box_Defloder_Shoes_Flod_Guards_for_Sneaker_and_Casual_Shoes_Soft_Materia___.jpg	2025-10-30 12:20:42.101963	2025-10-30 12:20:42.101963	\N
329	21	BATA Women's Vintage Th Flip Flop	\N	0	0	public/uploads/images/BATA_Women_s_Vintage_Th_Flip_Flop.jpg	2025-10-30 12:20:42.255535	2025-10-30 12:20:42.255535	\N
330	25	FLITE Women's Fl0366l Slippers	\N	0	0	public/uploads/images/FLITE_Women_s_Fl0366l_Slippers.jpg	2025-10-30 12:20:42.440427	2025-10-30 12:20:42.440427	\N
331	10	Sparx Womens Sx0167l Running Shoes	\N	0	0	public/uploads/images/Sparx_Womens_Sx0167l_Running_Shoes.jpg	2025-10-30 12:20:42.581693	2025-10-30 12:20:42.581693	\N
332	28	Red Tape Women's Walking Shoes	\N	0	0	public/uploads/images/Red_Tape_Women_s_Walking_Shoes.jpg	2025-10-30 12:20:42.713704	2025-10-30 12:20:42.713704	\N
333	11	Campus Women's Sd-062 Outdoor Sandals	\N	0	0	public/uploads/images/Campus_Women_s_Sd_062_Outdoor_Sandals.jpg	2025-10-30 12:20:42.840139	2025-10-30 12:20:42.840139	\N
334	3	FLITE womens Fl0291l Flip-Flop	\N	0	0	public/uploads/images/FLITE_womens_Fl0291l_Flip_Flop.jpg	2025-10-30 12:20:42.960167	2025-10-30 12:20:42.960167	\N
335	9	BATA Womens Felice Espadrilles	\N	0	0	public/uploads/images/BATA_Womens_Felice_Espadrilles.jpg	2025-10-30 12:20:43.105612	2025-10-30 12:20:43.105612	\N
336	20	Duosoft House Slipper for Women's Care Dr Orthopaedic Super Comfort Fitting Flat Cushion Chappal Flip-Flop for Ladies and ...	\N	0	0	public/uploads/images/Duosoft_House_Slipper_for_Women_s_Care_Dr_Orthopaedic_Super_Comfort_Fitting_Flat_Cushion_Chappal_Flip_Flop_for_Ladies_and____.jpg	2025-10-30 12:20:43.267093	2025-10-30 12:20:43.267093	\N
337	29	Campus Women's Cristy Running Shoes	\N	0	0	public/uploads/images/Campus_Women_s_Cristy_Running_Shoes.jpg	2025-10-30 12:20:43.532125	2025-10-30 12:20:43.532125	\N
338	19	DOCTOR EXTRA SOFT Flexible Memory Foam Women's Shoes for Walking Gym Training,Casual, Sports,Slip-On,Lightweight Lace up A...	\N	0	0	public/uploads/images/DOCTOR_EXTRA_SOFT_Flexible_Memory_Foam_Women_s_Shoes_for_Walking_Gym_Training_Casual__Sports_Slip_On_Lightweight_Lace_up_A___.jpg	2025-10-30 12:20:43.684869	2025-10-30 12:20:43.684869	\N
339	30	FLITE Women Flip-Flops	\N	0	0	public/uploads/images/FLITE_Women_Flip_Flops.jpg	2025-10-30 12:20:44.813829	2025-10-30 12:20:44.813829	\N
340	23	TRASE Women's Fashion Sandals | Light weight, Comfortable & Trendy Flatform Sandals for Girls | Soft Footbed | Casual and ...	\N	0	0	public/uploads/images/TRASE_Women_s_Fashion_Sandals___Light_weight__Comfortable___Trendy_Flatform_Sandals_for_Girls___Soft_Footbed___Casual_and____.jpg	2025-10-30 12:20:44.957768	2025-10-30 12:20:44.957768	\N
341	15	Campus Men's Maxico Running Shoes	\N	0	0	public/uploads/images/Campus_Men_s_Maxico_Running_Shoes.jpg	2025-10-30 12:20:45.087049	2025-10-30 12:20:45.087049	\N
342	8	Sparx Men's Running Shoes	\N	0	0	public/uploads/images/Sparx_Men_s_Running_Shoes.jpg	2025-10-30 12:20:45.214183	2025-10-30 12:20:45.214183	\N
344	21	Van Heusen Athleisure Men Regular Fit Joggers - Cotton Rich - Smart Tech, Easy Stain Release, Anti Stat, Ultra Soft, Quick...	\N	0	0	public/uploads/images/Van_Heusen_Athleisure_Men_Regular_Fit_Joggers___Cotton_Rich___Smart_Tech__Easy_Stain_Release__Anti_Stat__Ultra_Soft__Quick___.jpg	2025-10-30 12:20:45.482191	2025-10-30 12:20:45.482191	\N
345	25	Bourge Men's Loire-z126 Running Shoes	\N	0	0	public/uploads/images/Bourge_Men_s_Loire_z126_Running_Shoes.jpg	2025-10-30 12:20:45.666064	2025-10-30 12:20:45.666064	\N
346	4	Giordano Sport Shoes for Men	\N	0	0	public/uploads/images/Giordano_Sport_Shoes_for_Men.jpg	2025-10-30 12:20:45.875279	2025-10-30 12:20:45.875279	\N
347	22	U.S. POLO ASSN. Men's Regular fit T-Shirt	\N	0	0	public/uploads/images/U_S__POLO_ASSN__Men_s_Regular_fit_T_Shirt.jpg	2025-10-30 12:20:46.010596	2025-10-30 12:20:46.010596	\N
348	19	Merrell Men's Moab 2 Vent Low Rise Hiking Boots Grey (Castle Rock) 6.5 UK	\N	0	0	public/uploads/images/Merrell_Men_s_Moab_2_Vent_Low_Rise_Hiking_Boots_Grey__Castle_Rock__6_5_UK.jpg	2025-10-30 12:20:46.178567	2025-10-30 12:20:46.178567	\N
349	15	Bourge Mens Loire-z1 Running Shoes	\N	0	0	public/uploads/images/Bourge_Mens_Loire_z1_Running_Shoes.jpg	2025-10-30 12:20:46.339195	2025-10-30 12:20:46.339195	\N
350	4	Bourge Mens Vega-z5 Running Shoes	\N	0	0	public/uploads/images/Bourge_Mens_Vega_z5_Running_Shoes.jpg	2025-10-30 12:20:49.583079	2025-10-30 12:20:49.583079	\N
351	10	Nivia HY-Court 2.0 Badminton Shoe for Mens | Rubber Sole Shoes with Upper Mesh for Sports, Badminton, Volleyball, Squash, ...	\N	0	0	public/uploads/images/Nivia_HY_Court_2_0_Badminton_Shoe_for_Mens___Rubber_Sole_Shoes_with_Upper_Mesh_for_Sports__Badminton__Volleyball__Squash_____.jpg	2025-10-30 12:20:49.71017	2025-10-30 12:20:49.71017	\N
352	14	Woodland Mens G 40777cma Sneaker	\N	0	0	public/uploads/images/Woodland_Mens_G_40777cma_Sneaker.jpg	2025-10-30 12:20:49.825577	2025-10-30 12:20:49.825577	\N
353	17	Adidas Mens Throb M Running Shoes	\N	0	0	public/uploads/images/Adidas_Mens_Throb_M_Running_Shoes.jpg	2025-10-30 12:20:49.954612	2025-10-30 12:20:49.954612	\N
354	5	Power Men's Gallop Running Shoes	\N	0	0	public/uploads/images/Power_Men_s_Gallop_Running_Shoes.jpg	2025-10-30 12:20:50.136749	2025-10-30 12:20:50.136749	\N
355	21	Lotto Mens Vertigo Running Shoes	\N	0	0	public/uploads/images/Lotto_Mens_Vertigo_Running_Shoes.jpg	2025-10-30 12:20:50.333863	2025-10-30 12:20:50.333863	\N
356	19	Nike Men's Air Max Infuriate 2 Mid Premium	\N	0	0	public/uploads/images/Nike_Men_s_Air_Max_Infuriate_2_Mid_Premium.jpg	2025-10-30 12:20:50.86787	2025-10-30 12:20:50.86787	\N
357	26	Jockey 2714 Men's Super Combed Cotton Rich Solid Round Neck Half Sleeve T-Shirt	\N	0	0	public/uploads/images/Jockey_2714_Men_s_Super_Combed_Cotton_Rich_Solid_Round_Neck_Half_Sleeve_T_Shirt.jpg	2025-10-30 12:20:51.14897	2025-10-30 12:20:51.14897	\N
358	13	Campus Men's Running Shoes	\N	0	0	public/uploads/images/Campus_Men_s_Running_Shoes.jpg	2025-10-30 12:20:51.496282	2025-10-30 12:20:51.496282	\N
359	1	Nivia Flash Shoe Badminton Shoes for Mens | Rubber Sole with PVC Synthetic Leather Upper and mesh for Sports, Badminton, V...	\N	0	0	public/uploads/images/Nivia_Flash_Shoe_Badminton_Shoes_for_Mens___Rubber_Sole_with_PVC_Synthetic_Leather_Upper_and_mesh_for_Sports__Badminton__V___.jpg	2025-10-30 12:20:51.611395	2025-10-30 12:20:51.611395	\N
360	22	Jockey Men's Cotton Sport Shorts	\N	0	0	public/uploads/images/Jockey_Men_s_Cotton_Sport_Shorts.jpg	2025-10-30 12:20:52.99656	2025-10-30 12:20:52.99656	\N
361	6	Samsung 80 cm (32 Inches) Wondertainment Series HD Ready LED Smart TV UA32T4340BKXXL (Glossy Black)	\N	0	0	public/uploads/images/Samsung_80_cm__32_Inches__Wondertainment_Series_HD_Ready_LED_Smart_TV_UA32T4340BKXXL__Glossy_Black_.jpg	2025-10-30 12:20:54.405632	2025-10-30 12:20:54.405632	\N
362	15	MI 80 cm (32 inches) 5A Series HD Ready Smart Android LED TV L32M7-5AIN (Black)	\N	0	0	public/uploads/images/MI_80_cm__32_inches__5A_Series_HD_Ready_Smart_Android_LED_TV_L32M7_5AIN__Black_.jpg	2025-10-30 12:20:54.787409	2025-10-30 12:20:54.787409	\N
363	7	Redmi 80 cm (32 inches) Android 11 Series HD Ready Smart LED TV | L32M6-RA/L32M7-RA (Black)	\N	0	0	public/uploads/images/Redmi_80_cm__32_inches__Android_11_Series_HD_Ready_Smart_LED_TV___L32M6_RA_L32M7_RA__Black_.jpg	2025-10-30 12:20:55.138661	2025-10-30 12:20:55.138661	\N
364	12	OnePlus 138 cm (55 inches) Y Series 4K Ultra HD Smart Android LED TV 55Y1S Pro (Black)	\N	0	0	public/uploads/images/OnePlus_138_cm__55_inches__Y_Series_4K_Ultra_HD_Smart_Android_LED_TV_55Y1S_Pro__Black_.jpg	2025-10-30 12:20:55.492546	2025-10-30 12:20:55.492546	\N
365	30	OnePlus 80 cm (32 inches) Y Series HD Ready LED Smart Android TV 32Y1 (Black)	\N	0	0	public/uploads/images/OnePlus_80_cm__32_inches__Y_Series_HD_Ready_LED_Smart_Android_TV_32Y1__Black_.jpg	2025-10-30 12:20:55.926295	2025-10-30 12:20:55.926295	\N
366	13	Acer 80 cm (32 inches) I Series HD Ready Android Smart LED TV AR32AR2841HDFL (Black)	\N	0	0	public/uploads/images/Acer_80_cm__32_inches__I_Series_HD_Ready_Android_Smart_LED_TV_AR32AR2841HDFL__Black_.jpg	2025-10-30 12:20:56.291411	2025-10-30 12:20:56.291411	\N
367	19	Redmi 108 cm (43 inches) Android 11 Series Full HD Smart LED TV L43M6-RA/L43M7-RA (Black)	\N	0	0	public/uploads/images/Redmi_108_cm__43_inches__Android_11_Series_Full_HD_Smart_LED_TV_L43M6_RA_L43M7_RA__Black_.jpg	2025-10-30 12:20:56.737872	2025-10-30 12:20:56.737872	\N
368	15	VW 80 cm (32 inches) Frameless Series HD Ready Android Smart LED TV VW32S (Black)	\N	0	0	public/uploads/images/VW_80_cm__32_inches__Frameless_Series_HD_Ready_Android_Smart_LED_TV_VW32S__Black_.jpg	2025-10-30 12:20:58.141955	2025-10-30 12:20:58.141955	\N
369	1	Samsung 108 cm (43 inches) Crystal 4K Neo Series Ultra HD Smart LED TV UA43AUE65AKXXL (Black)	\N	0	0	public/uploads/images/Samsung_108_cm__43_inches__Crystal_4K_Neo_Series_Ultra_HD_Smart_LED_TV_UA43AUE65AKXXL__Black_.jpg	2025-10-30 12:20:58.482833	2025-10-30 12:20:58.482833	\N
370	12	Samsung 108 cm (43 inches) Crystal 4K Series Ultra HD Smart LED TV UA43AUE60AKLXL (Black)	\N	0	0	public/uploads/images/Samsung_108_cm__43_inches__Crystal_4K_Series_Ultra_HD_Smart_LED_TV_UA43AUE60AKLXL__Black_.jpg	2025-10-30 12:20:58.805232	2025-10-30 12:20:58.805232	\N
371	26	LG 80 cm (32 inches) HD Ready Smart LED TV 32LM563BPTC (Dark Iron Gray)	\N	0	0	public/uploads/images/LG_80_cm__32_inches__HD_Ready_Smart_LED_TV_32LM563BPTC__Dark_Iron_Gray_.jpg	2025-10-30 12:20:59.159539	2025-10-30 12:20:59.159539	\N
372	9	OnePlus 126 cm (50 inches) Y Series 4K Ultra HD Smart Android LED TV 50Y1S Pro (Black)	\N	0	0	public/uploads/images/OnePlus_126_cm__50_inches__Y_Series_4K_Ultra_HD_Smart_Android_LED_TV_50Y1S_Pro__Black_.jpg	2025-10-30 12:20:59.492694	2025-10-30 12:20:59.492694	\N
373	15	Acer 139 cm (55 inches) I Series 4K Ultra HD Android Smart LED TV AR55AR2851UDFL (Black)	\N	0	0	public/uploads/images/Acer_139_cm__55_inches__I_Series_4K_Ultra_HD_Android_Smart_LED_TV_AR55AR2851UDFL__Black_.jpg	2025-10-30 12:20:59.827804	2025-10-30 12:20:59.827804	\N
374	19	VW 80 cm (32 inches) Frameless Series HD Ready LED TV VW32A (Black)	\N	0	0	public/uploads/images/VW_80_cm__32_inches__Frameless_Series_HD_Ready_LED_TV_VW32A__Black_.jpg	2025-10-30 12:21:00.1852	2025-10-30 12:21:00.1852	\N
375	18	OnePlus 108 cm (43 inches) Y Series 4K Ultra HD Smart Android LED TV 43Y1S Pro (Black)	\N	0	0	public/uploads/images/OnePlus_108_cm__43_inches__Y_Series_4K_Ultra_HD_Smart_Android_LED_TV_43Y1S_Pro__Black_.jpg	2025-10-30 12:21:00.502979	2025-10-30 12:21:00.502979	\N
376	13	Hisense 139 cm (55 inches) Bezelless Series 4K Ultra HD Smart LED Google TV 55A6H (Black)	\N	0	0	public/uploads/images/Hisense_139_cm__55_inches__Bezelless_Series_4K_Ultra_HD_Smart_LED_Google_TV_55A6H__Black_.jpg	2025-10-30 12:21:00.844073	2025-10-30 12:21:00.844073	\N
378	10	TCL 100 cm (40 inches) Full HD Certified Android Smart LED TV 40S6505 (Black)	\N	0	0	public/uploads/images/TCL_100_cm__40_inches__Full_HD_Certified_Android_Smart_LED_TV_40S6505__Black_.jpg	2025-10-30 12:21:01.554757	2025-10-30 12:21:01.554757	\N
379	30	Redmi 108 cm (43 inches) 4K Ultra HD Android Smart LED TV X43 | L43R7-7AIN (Black)	\N	0	0	public/uploads/images/Redmi_108_cm__43_inches__4K_Ultra_HD_Android_Smart_LED_TV_X43___L43R7_7AIN__Black_.jpg	2025-10-30 12:21:01.901673	2025-10-30 12:21:01.901673	\N
380	18	LG 108 cm (43 inches) 4K Ultra HD Smart LED TV 43UQ7500PSF (Ceramic Black)	\N	0	0	public/uploads/images/LG_108_cm__43_inches__4K_Ultra_HD_Smart_LED_TV_43UQ7500PSF__Ceramic_Black_.jpg	2025-10-30 12:21:02.253277	2025-10-30 12:21:02.253277	\N
381	4	DURACELL 36 Watts Fast Wall Charger Adapter, Type C Power Delivery & QC 3.0 USB Charger Fast Charging Compatible with iPho...	\N	0	0	public/uploads/images/DURACELL_36_Watts_Fast_Wall_Charger_Adapter__Type_C_Power_Delivery___QC_3_0_USB_Charger_Fast_Charging_Compatible_with_iPho___.jpg	2025-10-30 12:21:02.389721	2025-10-30 12:21:02.389721	\N
382	8	DearJoy Big Fibre Filled Baby Pillow and Stuffed Animal Elephant Soft Toy of Plush Hugging Pillow Material for Kids Boy/Gi...	\N	0	0	public/uploads/images/DearJoy_Big_Fibre_Filled_Baby_Pillow_and_Stuffed_Animal_Elephant_Soft_Toy_of_Plush_Hugging_Pillow_Material_for_Kids_Boy_Gi___.jpg	2025-10-30 12:21:02.528563	2025-10-30 12:21:02.528563	\N
383	8	Centy Toys Plastic Pull Back Auto Rickshaw, Number Of Pieces: 1, Multicolour	\N	0	0	public/uploads/images/Centy_Toys_Plastic_Pull_Back_Auto_Rickshaw__Number_Of_Pieces__1__Multicolour.jpg	2025-10-30 12:21:02.662869	2025-10-30 12:21:02.662869	\N
384	25	Skillmatics Board Game - Rapid Rumble, Educational and Clever Category Game, Games for Kids, Teens & Adults	\N	0	0	public/uploads/images/Skillmatics_Board_Game___Rapid_Rumble__Educational_and_Clever_Category_Game__Games_for_Kids__Teens___Adults.jpg	2025-10-30 12:21:03.030673	2025-10-30 12:21:03.030673	\N
385	1	Harry Potter 1–3 Box Set: A Magical Adventure Begins	\N	0	0	public/uploads/images/Harry_Potter_1___3_Box_Set__A_Magical_Adventure_Begins.jpg	2025-10-30 12:21:03.1689	2025-10-30 12:21:03.1689	\N
386	29	zest 4 toyz Globe for Kids, Stem Steam Educational World Globe with Magnifying Glass for Kids/Political Globe/Office Glob...	\N	0	0	public/uploads/images/zest_4_toyz_Globe_for_Kids__Stem_Steam_Educational_World_Globe_with_Magnifying_Glass_for_Kids_Political_Globe_Office_Glob___.jpg	2025-10-30 12:21:03.574232	2025-10-30 12:21:03.574232	\N
387	27	Aashirvaad Nature's Super Foods Organic Arhar/Tur Dal Pouch, 500 g	\N	0	0	public/uploads/images/Aashirvaad_Nature_s_Super_Foods_Organic_Arhar_Tur_Dal_Pouch__500_g.jpg	2025-10-30 12:21:03.715802	2025-10-30 12:21:03.715802	\N
388	6	Drawing Book A4 Size Approx | Plain Sketch Pad for Kids, Students & Artists | 34 White Blank Unruled Pages | 29.5 x 21 cm...	\N	0	0	public/uploads/images/Drawing_Book_A4_Size_Approx___Plain_Sketch_Pad_for_Kids__Students___Artists___34_White_Blank_Unruled_Pages___29_5_x_21_cm___.jpg	2025-10-30 12:21:03.951458	2025-10-30 12:21:03.951458	\N
389	8	pTron Volta 12W Fast Charging USB Wall Charger with 1m Micro USB Cable, Made in India, BIS Certified Single Port USB Wall ...	\N	0	0	public/uploads/images/pTron_Volta_12W_Fast_Charging_USB_Wall_Charger_with_1m_Micro_USB_Cable__Made_in_India__BIS_Certified_Single_Port_USB_Wall____.jpg	2025-10-30 12:21:05.181285	2025-10-30 12:21:05.181285	\N
390	25	Cubelelo QiYi QiDi S 2x2 Stickerless Speedcube Puzzle for Kids & Adults Magic Speedy Stress Buster Brainstorming Puzzle Cu...	\N	0	0	public/uploads/images/Cubelelo_QiYi_QiDi_S_2x2_Stickerless_Speedcube_Puzzle_for_Kids___Adults_Magic_Speedy_Stress_Buster_Brainstorming_Puzzle_Cu___.jpg	2025-10-30 12:21:05.38375	2025-10-30 12:21:05.38375	\N
391	25	VGRASSP Handheld Video Game Console, Retro Mini Game with 400 Classic Sup Game TV Compatible for Kids, Rechargeable 8 Bit ...	\N	0	0	public/uploads/images/VGRASSP_Handheld_Video_Game_Console__Retro_Mini_Game_with_400_Classic_Sup_Game_TV_Compatible_for_Kids__Rechargeable_8_Bit____.jpg	2025-10-30 12:21:05.546758	2025-10-30 12:21:05.546758	\N
392	12	Funskool Fundough - Mini Fun Pack ,Shaping and Sculpting , 3years + ,6 Pieces Multi-Colour	\N	0	0	public/uploads/images/Funskool_Fundough___Mini_Fun_Pack__Shaping_and_Sculpting___3years____6_Pieces_Multi_Colour.jpg	2025-10-30 12:21:05.67797	2025-10-30 12:21:05.67797	\N
393	29	Cr18 Collection 2 In 1 Baby Horse Rider And Rocker For Kids Age 1-5 Years (Multicolour)	\N	0	0	public/uploads/images/Cr18_Collection_2_In_1_Baby_Horse_Rider_And_Rocker_For_Kids_Age_1_5_Years__Multicolour_.jpg	2025-10-30 12:21:05.900777	2025-10-30 12:21:05.900777	\N
394	22	Smartivity Telescope STEM DIY Toys for Kids 8 to 14 Years | Measure Hight & Distance | Best Birthday Gifts for Boys & Girl...	\N	0	0	public/uploads/images/Smartivity_Telescope_STEM_DIY_Toys_for_Kids_8_to_14_Years___Measure_Hight___Distance___Best_Birthday_Gifts_for_Boys___Girl___.jpg	2025-10-30 12:21:06.104959	2025-10-30 12:21:06.104959	\N
395	2	Cubelelo Drift 3x3 (Mirror Silver) Stickerless Magic Speed Cube for Kids & Adults Speedy Stress Buster Brainstorming Puzzle	\N	0	0	public/uploads/images/Cubelelo_Drift_3x3__Mirror_Silver__Stickerless_Magic_Speed_Cube_for_Kids___Adults_Speedy_Stress_Buster_Brainstorming_Puzzle.jpg	2025-10-30 12:21:06.680505	2025-10-30 12:21:06.680505	\N
396	17	Toy Gun with Jump Ejectinging Magazine, Soft Bullets, Pistol Toys forBirthday Boy Foam Blaster Soft Bullet Play Gun with 1...	\N	0	0	public/uploads/images/Toy_Gun_with_Jump_Ejectinging_Magazine__Soft_Bullets__Pistol_Toys_forBirthday_Boy_Foam_Blaster_Soft_Bullet_Play_Gun_with_1___.jpg	2025-10-30 12:21:07.829849	2025-10-30 12:21:07.829849	\N
397	15	SEAHELTON Flash Cards for Kids Talking English Words Flash Cards Preschool Electronic Reading Early Talking Flashcards Toy...	\N	0	0	public/uploads/images/SEAHELTON_Flash_Cards_for_Kids_Talking_English_Words_Flash_Cards_Preschool_Electronic_Reading_Early_Talking_Flashcards_Toy___.jpg	2025-10-30 12:21:10.123651	2025-10-30 12:21:10.123651	\N
398	24	Happiesta Toys Talking Cactus Baby Toys for Kids Dancing Cactus Toys Can Sing Wriggle & Singing Recording Repeat What You ...	\N	0	0	public/uploads/images/Happiesta_Toys_Talking_Cactus_Baby_Toys_for_Kids_Dancing_Cactus_Toys_Can_Sing_Wriggle___Singing_Recording_Repeat_What_You____.jpg	2025-10-30 12:21:10.698735	2025-10-30 12:21:10.698735	\N
399	30	Toys Talking Cactus Baby Toys for Kids Dancing Cactus Toys Can Sing Wriggle & Singing Recording Repeat What You Say Funny ...	\N	0	0	public/uploads/images/Toys_Talking_Cactus_Baby_Toys_for_Kids_Dancing_Cactus_Toys_Can_Sing_Wriggle___Singing_Recording_Repeat_What_You_Say_Funny____.jpg	2025-10-30 12:21:10.899585	2025-10-30 12:21:10.899585	\N
400	27	VARIETY CANVAS 50 Sheet A5 Sketchbook Set | Top Spiral-Bound Sketchpad for Artists | Sketching and Drawing Acid Free Pape...	\N	0	0	public/uploads/images/VARIETY_CANVAS_50_Sheet_A5_Sketchbook_Set___Top_Spiral_Bound_Sketchpad_for_Artists___Sketching_and_Drawing_Acid_Free_Pape___.jpg	2025-10-30 12:21:11.096347	2025-10-30 12:21:11.096347	\N
\.


--
-- Data for Name: stores; Type: TABLE DATA; Schema: public; Owner: nimons_user
--

COPY public.stores (store_id, user_id, store_name, store_description, store_logo_path, balance, created_at, updated_at) FROM stdin;
1	1	Pinnacle Emporium	Welcome to Pinnacle Emporium, your one-stop shop for all your needs.	\N	0	2025-10-30 12:17:58.386075	2025-10-30 12:17:58.386075
2	2	Zenith Mart	Welcome to Zenith Mart, your one-stop shop for all your needs.	\N	0	2025-10-30 12:17:58.487485	2025-10-30 12:17:58.487485
3	3	Oasis Outlet	Welcome to Oasis Outlet, your one-stop shop for all your needs.	\N	0	2025-10-30 12:17:58.586726	2025-10-30 12:17:58.586726
4	4	Quantum Bazaar	Welcome to Quantum Bazaar, your one-stop shop for all your needs.	\N	0	2025-10-30 12:17:58.686039	2025-10-30 12:17:58.686039
5	5	Nexus Retail	Welcome to Nexus Retail, your one-stop shop for all your needs.	\N	0	2025-10-30 12:17:58.786913	2025-10-30 12:17:58.786913
6	6	Celestial Corner	Welcome to Celestial Corner, your one-stop shop for all your needs.	\N	0	2025-10-30 12:17:58.886889	2025-10-30 12:17:58.886889
7	7	Terra Firma Finds	Welcome to Terra Firma Finds, your one-stop shop for all your needs.	\N	0	2025-10-30 12:17:58.985951	2025-10-30 12:17:58.985951
8	8	Elysian Emporium	Welcome to Elysian Emporium, your one-stop shop for all your needs.	\N	0	2025-10-30 12:17:59.085065	2025-10-30 12:17:59.085065
9	9	Apex Market	Welcome to Apex Market, your one-stop shop for all your needs.	\N	0	2025-10-30 12:17:59.184291	2025-10-30 12:17:59.184291
10	10	Radiant Retail	Welcome to Radiant Retail, your one-stop shop for all your needs.	\N	0	2025-10-30 12:17:59.283915	2025-10-30 12:17:59.283915
11	11	Sapphire Store	Welcome to Sapphire Store, your one-stop shop for all your needs.	\N	0	2025-10-30 12:17:59.383058	2025-10-30 12:17:59.383058
12	12	Golden Goose Goods	Welcome to Golden Goose Goods, your one-stop shop for all your needs.	\N	0	2025-10-30 12:17:59.482093	2025-10-30 12:17:59.482093
13	13	Silver Lining Supplies	Welcome to Silver Lining Supplies, your one-stop shop for all your needs.	\N	0	2025-10-30 12:17:59.581612	2025-10-30 12:17:59.581612
14	14	Diamond Deals	Welcome to Diamond Deals, your one-stop shop for all your needs.	\N	0	2025-10-30 12:17:59.680717	2025-10-30 12:17:59.680717
15	15	Ruby Retail	Welcome to Ruby Retail, your one-stop shop for all your needs.	\N	0	2025-10-30 12:17:59.77985	2025-10-30 12:17:59.77985
16	16	Emerald Emporium	Welcome to Emerald Emporium, your one-stop shop for all your needs.	\N	0	2025-10-30 12:17:59.879208	2025-10-30 12:17:59.879208
17	17	Garnet Goods	Welcome to Garnet Goods, your one-stop shop for all your needs.	\N	0	2025-10-30 12:17:59.978272	2025-10-30 12:17:59.978272
18	18	Topaz Treasures	Welcome to Topaz Treasures, your one-stop shop for all your needs.	\N	0	2025-10-30 12:18:00.075441	2025-10-30 12:18:00.075441
19	19	Opal Outlet	Welcome to Opal Outlet, your one-stop shop for all your needs.	\N	0	2025-10-30 12:18:00.172527	2025-10-30 12:18:00.172527
20	20	Amethyst Alley	Welcome to Amethyst Alley, your one-stop shop for all your needs.	\N	0	2025-10-30 12:18:00.270174	2025-10-30 12:18:00.270174
21	21	The Gadget Grove	Welcome to The Gadget Grove, your one-stop shop for all your needs.	\N	0	2025-10-30 12:18:00.367047	2025-10-30 12:18:00.367047
22	22	The Fashion Frontier	Welcome to The Fashion Frontier, your one-stop shop for all your needs.	\N	0	2025-10-30 12:18:00.464584	2025-10-30 12:18:00.464584
23	23	The Book Nook	Welcome to The Book Nook, your one-stop shop for all your needs.	\N	0	2025-10-30 12:18:00.56254	2025-10-30 12:18:00.56254
24	24	The Sports Spot	Welcome to The Sports Spot, your one-stop shop for all your needs.	\N	0	2025-10-30 12:18:00.659512	2025-10-30 12:18:00.659512
25	25	The Pet Pad	Welcome to The Pet Pad, your one-stop shop for all your needs.	\N	0	2025-10-30 12:18:00.756935	2025-10-30 12:18:00.756935
26	26	The Health Hub	Welcome to The Health Hub, your one-stop shop for all your needs.	\N	0	2025-10-30 12:18:00.854049	2025-10-30 12:18:00.854049
27	27	The Beauty Boutique	Welcome to The Beauty Boutique, your one-stop shop for all your needs.	\N	0	2025-10-30 12:18:00.952277	2025-10-30 12:18:00.952277
28	28	The Home Haven	Welcome to The Home Haven, your one-stop shop for all your needs.	\N	0	2025-10-30 12:18:01.049664	2025-10-30 12:18:01.049664
29	29	The Toy Trove	Welcome to The Toy Trove, your one-stop shop for all your needs.	\N	0	2025-10-30 12:18:01.146705	2025-10-30 12:18:01.146705
30	30	The Auto Annex	Welcome to The Auto Annex, your one-stop shop for all your needs.	\N	0	2025-10-30 12:18:01.244123	2025-10-30 12:18:01.244123
\.


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: nimons_user
--

COPY public.users (user_id, email, password, role, name, address, balance, created_at, updated_at) FROM stdin;
1	seller0@example.com	$2y$10$H8E4aovxEATl63lcoV9oqujrtY/bXlwbrylAnbgQZ4WXt/5RllqYK	SELLER	Seller 0	Address 0	0	2025-10-30 12:17:58.381633	2025-10-30 12:17:58.381633
2	seller1@example.com	$2y$10$vP3t1AQW4zqx/Ugx1JpjteDdVnJAwT9EZ24lyQmmXLw6XEJ0.zA4O	SELLER	Seller 1	Address 1	0	2025-10-30 12:17:58.484192	2025-10-30 12:17:58.484192
3	seller2@example.com	$2y$10$c/5xjtyi6tnjv1QBj0hT..sWxVuqWm7gTx6ko3MWAy.qb6xfymvNu	SELLER	Seller 2	Address 2	0	2025-10-30 12:17:58.58383	2025-10-30 12:17:58.58383
4	seller3@example.com	$2y$10$eVBybAHkw32Z/6ZXiFIPRe7FNNmiP3TzkIGaYoQr/0Y8sQbOANSwe	SELLER	Seller 3	Address 3	0	2025-10-30 12:17:58.682818	2025-10-30 12:17:58.682818
5	seller4@example.com	$2y$10$0gjm9xPO5dkCKfBcvRLukOh59rs7T2ItHKsC3r.e3/QhBrFf7ZVY.	SELLER	Seller 4	Address 4	0	2025-10-30 12:17:58.783267	2025-10-30 12:17:58.783267
6	seller5@example.com	$2y$10$ZOQ/qw3XYL1G5xjM1PuuKObd3wBIFSgRvcw9y0Ktbl3BgBUUMyJbS	SELLER	Seller 5	Address 5	0	2025-10-30 12:17:58.884058	2025-10-30 12:17:58.884058
7	seller6@example.com	$2y$10$Xg2e6khMjFcPKvJ63Y/Q9envX7I0BIACBNxBs4npO7LG61N53dhLq	SELLER	Seller 6	Address 6	0	2025-10-30 12:17:58.983066	2025-10-30 12:17:58.983066
8	seller7@example.com	$2y$10$rB8PmU9D82VoiyxASDp70OcFyrvCeOJkep5.HFwLU1bE1DR3FVjHS	SELLER	Seller 7	Address 7	0	2025-10-30 12:17:59.08223	2025-10-30 12:17:59.08223
9	seller8@example.com	$2y$10$zScFGC4K/204pX09aNPdC.vBgUDVNyFT2Yj9vik2cDtx9d6ydGCa.	SELLER	Seller 8	Address 8	0	2025-10-30 12:17:59.18113	2025-10-30 12:17:59.18113
10	seller9@example.com	$2y$10$aIkw3hLPqnpOzlP8w.GFZuxLRQqyEbhLx67J/QmvoyuP6WBFIYRyy	SELLER	Seller 9	Address 9	0	2025-10-30 12:17:59.28061	2025-10-30 12:17:59.28061
11	seller10@example.com	$2y$10$Ue1D03YDI2pIr/kmqtV70uTB9sFLNl4wfigY/7lUhX3MuEMgSv0ym	SELLER	Seller 10	Address 10	0	2025-10-30 12:17:59.380145	2025-10-30 12:17:59.380145
12	seller11@example.com	$2y$10$y2XkFfZpLgri44RSyLLWL.Vx0Wr92cYVO2LJny2aLOoSOEO2PkMWa	SELLER	Seller 11	Address 11	0	2025-10-30 12:17:59.478899	2025-10-30 12:17:59.478899
13	seller12@example.com	$2y$10$Uw2fcs4PXmgalnpBom9dPeoClY7zcNGk7L9qtmsCziJluUThR9o.O	SELLER	Seller 12	Address 12	0	2025-10-30 12:17:59.578785	2025-10-30 12:17:59.578785
14	seller13@example.com	$2y$10$PhWclxeaRcC.XqkTg.IT..5TTGxXsN0EfkwbqajykBwd.WpEYdXgm	SELLER	Seller 13	Address 13	0	2025-10-30 12:17:59.677852	2025-10-30 12:17:59.677852
15	seller14@example.com	$2y$10$hCgD963OVi08rNYNveH1UexhVTHAu6Ydd0xqo6OXoHhmBQcfGjuBa	SELLER	Seller 14	Address 14	0	2025-10-30 12:17:59.777496	2025-10-30 12:17:59.777496
16	seller15@example.com	$2y$10$Wo4hGK2IjikBiEp2YxIsoeiKcyhVn8APygmY23RiuhqA58Tr3L/Xi	SELLER	Seller 15	Address 15	0	2025-10-30 12:17:59.876435	2025-10-30 12:17:59.876435
17	seller16@example.com	$2y$10$H97ddikCPExURJsHoSzLHu5YNffOGi3b71rQksxkgdyCLbz91j/Me	SELLER	Seller 16	Address 16	0	2025-10-30 12:17:59.975079	2025-10-30 12:17:59.975079
18	seller17@example.com	$2y$10$wYj2zr/zRUHLS//W.W5LAeqsQUNE2WTxO4cqArQ67Es.L3p/OS7W.	SELLER	Seller 17	Address 17	0	2025-10-30 12:18:00.073095	2025-10-30 12:18:00.073095
19	seller18@example.com	$2y$10$b09YGY1O32IEhrGRU8SLxOGjxm7PvXHQTaYGs5tPIvH1MfP3teiqq	SELLER	Seller 18	Address 18	0	2025-10-30 12:18:00.169586	2025-10-30 12:18:00.169586
20	seller19@example.com	$2y$10$.V0O6QICm9wrbiriXY7b1uaF2IvJetblqKnahj7OWpCoQP7GX8TRK	SELLER	Seller 19	Address 19	0	2025-10-30 12:18:00.266901	2025-10-30 12:18:00.266901
21	seller20@example.com	$2y$10$wjmKm2bUm981leq2GwEvn.e4exIqwiDpZa4SwBKGmRXFPgkFIHymK	SELLER	Seller 20	Address 20	0	2025-10-30 12:18:00.364179	2025-10-30 12:18:00.364179
22	seller21@example.com	$2y$10$RKg.k2t/y/4HfV.91.6uzuywrjDRJ7sHUHVC55jfNFuGjS.2pgVNi	SELLER	Seller 21	Address 21	0	2025-10-30 12:18:00.461565	2025-10-30 12:18:00.461565
23	seller22@example.com	$2y$10$G1bffgGi5LAqEHhP2HgFl.vAwE4dMDsJcf9rmjeD73Ja7OT5TJj7m	SELLER	Seller 22	Address 22	0	2025-10-30 12:18:00.559066	2025-10-30 12:18:00.559066
24	seller23@example.com	$2y$10$WpnN4Aot1s2Kth1fZ8yho.BgR2PyV8zsIhuAc/qlToO8ox1oLeDyS	SELLER	Seller 23	Address 23	0	2025-10-30 12:18:00.656545	2025-10-30 12:18:00.656545
25	seller24@example.com	$2y$10$VAD0TOqIaEUrRlI70jcV8ONNSGJe2NuvF2he2EECRmwb47q3/tLd2	SELLER	Seller 24	Address 24	0	2025-10-30 12:18:00.753834	2025-10-30 12:18:00.753834
26	seller25@example.com	$2y$10$8C8PTGaUCR8DOKQhdYwQt.yX6b.U0orjngzwMtZIAy90umimzpZWa	SELLER	Seller 25	Address 25	0	2025-10-30 12:18:00.851163	2025-10-30 12:18:00.851163
27	seller26@example.com	$2y$10$wQAfDLXb3kWdRXROINPFRu1OLEWIZUwbX0JH35JqAiJHYcwrGox.2	SELLER	Seller 26	Address 26	0	2025-10-30 12:18:00.949028	2025-10-30 12:18:00.949028
28	seller27@example.com	$2y$10$G9NGhedMqpro90ugPalXfu6wwMGOK94lm3Z50Xw7.szcEF28f6NJK	SELLER	Seller 27	Address 27	0	2025-10-30 12:18:01.046686	2025-10-30 12:18:01.046686
29	seller28@example.com	$2y$10$4witkc9URnJko3PhbM8bGOY4DxPNc24NKOlcco1MbDem2MY.ew1vy	SELLER	Seller 28	Address 28	0	2025-10-30 12:18:01.143728	2025-10-30 12:18:01.143728
30	seller29@example.com	$2y$10$M5kpbe1fvT802FQI7hPDeeeEwDpIn4U3/s9p7Kn9k2u8c6tRk9SnC	SELLER	Seller 29	Address 29	0	2025-10-30 12:18:01.241125	2025-10-30 12:18:01.241125
\.


--
-- Name: cart_items_cart_item_id_seq; Type: SEQUENCE SET; Schema: public; Owner: nimons_user
--

SELECT pg_catalog.setval('public.cart_items_cart_item_id_seq', 1, false);


--
-- Name: categories_category_id_seq; Type: SEQUENCE SET; Schema: public; Owner: nimons_user
--

SELECT pg_catalog.setval('public.categories_category_id_seq', 20, true);


--
-- Name: order_items_order_item_id_seq; Type: SEQUENCE SET; Schema: public; Owner: nimons_user
--

SELECT pg_catalog.setval('public.order_items_order_item_id_seq', 1, false);


--
-- Name: orders_order_id_seq; Type: SEQUENCE SET; Schema: public; Owner: nimons_user
--

SELECT pg_catalog.setval('public.orders_order_id_seq', 1, false);


--
-- Name: products_product_id_seq; Type: SEQUENCE SET; Schema: public; Owner: nimons_user
--

SELECT pg_catalog.setval('public.products_product_id_seq', 400, true);


--
-- Name: stores_store_id_seq; Type: SEQUENCE SET; Schema: public; Owner: nimons_user
--

SELECT pg_catalog.setval('public.stores_store_id_seq', 30, true);


--
-- Name: users_user_id_seq; Type: SEQUENCE SET; Schema: public; Owner: nimons_user
--

SELECT pg_catalog.setval('public.users_user_id_seq', 30, true);


--
-- Name: cart_items cart_items_buyer_id_product_id_key; Type: CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.cart_items
    ADD CONSTRAINT cart_items_buyer_id_product_id_key UNIQUE (buyer_id, product_id);


--
-- Name: cart_items cart_items_pkey; Type: CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.cart_items
    ADD CONSTRAINT cart_items_pkey PRIMARY KEY (cart_item_id);


--
-- Name: categories categories_name_key; Type: CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.categories
    ADD CONSTRAINT categories_name_key UNIQUE (name);


--
-- Name: categories categories_pkey; Type: CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.categories
    ADD CONSTRAINT categories_pkey PRIMARY KEY (category_id);


--
-- Name: category_item category_item_pkey; Type: CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.category_item
    ADD CONSTRAINT category_item_pkey PRIMARY KEY (category_id, product_id);


--
-- Name: order_items order_items_pkey; Type: CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.order_items
    ADD CONSTRAINT order_items_pkey PRIMARY KEY (order_item_id);


--
-- Name: orders orders_pkey; Type: CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.orders
    ADD CONSTRAINT orders_pkey PRIMARY KEY (order_id);


--
-- Name: products products_pkey; Type: CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.products
    ADD CONSTRAINT products_pkey PRIMARY KEY (product_id);


--
-- Name: stores stores_pkey; Type: CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.stores
    ADD CONSTRAINT stores_pkey PRIMARY KEY (store_id);


--
-- Name: stores stores_store_name_key; Type: CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.stores
    ADD CONSTRAINT stores_store_name_key UNIQUE (store_name);


--
-- Name: stores stores_user_id_key; Type: CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.stores
    ADD CONSTRAINT stores_user_id_key UNIQUE (user_id);


--
-- Name: users users_email_key; Type: CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_key UNIQUE (email);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (user_id);


--
-- Name: cart_items cart_items_buyer_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.cart_items
    ADD CONSTRAINT cart_items_buyer_id_fkey FOREIGN KEY (buyer_id) REFERENCES public.users(user_id) ON DELETE CASCADE;


--
-- Name: cart_items cart_items_product_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.cart_items
    ADD CONSTRAINT cart_items_product_id_fkey FOREIGN KEY (product_id) REFERENCES public.products(product_id) ON DELETE CASCADE;


--
-- Name: category_item category_item_category_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.category_item
    ADD CONSTRAINT category_item_category_id_fkey FOREIGN KEY (category_id) REFERENCES public.categories(category_id) ON DELETE CASCADE;


--
-- Name: category_item category_item_product_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.category_item
    ADD CONSTRAINT category_item_product_id_fkey FOREIGN KEY (product_id) REFERENCES public.products(product_id) ON DELETE CASCADE;


--
-- Name: order_items order_items_order_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.order_items
    ADD CONSTRAINT order_items_order_id_fkey FOREIGN KEY (order_id) REFERENCES public.orders(order_id) ON DELETE CASCADE;


--
-- Name: order_items order_items_product_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.order_items
    ADD CONSTRAINT order_items_product_id_fkey FOREIGN KEY (product_id) REFERENCES public.products(product_id) ON DELETE SET NULL;


--
-- Name: orders orders_buyer_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.orders
    ADD CONSTRAINT orders_buyer_id_fkey FOREIGN KEY (buyer_id) REFERENCES public.users(user_id) ON DELETE SET NULL;


--
-- Name: orders orders_store_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.orders
    ADD CONSTRAINT orders_store_id_fkey FOREIGN KEY (store_id) REFERENCES public.stores(store_id) ON DELETE SET NULL;


--
-- Name: products products_store_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.products
    ADD CONSTRAINT products_store_id_fkey FOREIGN KEY (store_id) REFERENCES public.stores(store_id) ON DELETE CASCADE;


--
-- Name: stores stores_user_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.stores
    ADD CONSTRAINT stores_user_id_fkey FOREIGN KEY (user_id) REFERENCES public.users(user_id) ON DELETE CASCADE;


--
-- PostgreSQL database dump complete
--

\unrestrict YSrbCnCqiLEdfugIwnk09vrNiOgTd4FgPOZvEgjNp7qxQ8W4yPKqLy9VLZzmY3A

