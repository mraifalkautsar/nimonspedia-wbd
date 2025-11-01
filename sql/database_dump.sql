--
-- PostgreSQL database dump
--

\restrict jYW5oQtpssxBRSebsq8BylZNaVnheMS9ef85gocOLSGtGMaz7rT9WvPfYhm7rVU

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
    password character varying(255) NOT NULL,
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
1	30	Lloyd 1.5 Ton 3 Star Inverter Split Ac (5 In 1 Convertible, Copper, Anti-Viral + Pm 2.5 Filter, 2023 Model, White, Gls18I3...	This is a generic description for Lloyd 1.5 Ton 3 Star Inverter Split Ac (5 In 1 Convertible, Copper, Anti-Viral + Pm 2.5 Filter, 2023 Model, White, Gls18I3....	32999	45	public/uploads/images/Lloyd_1_5_Ton_3_Star_Inverter_Split_Ac__5_In_1_Convertible__Copper__Anti_Viral___Pm_2_5_Filter__2023_Model__White__Gls18I3___.jpg	2025-10-31 18:28:35.773434	2025-10-31 18:28:35.773434	\N
2	4	LG 1.5 Ton 5 Star AI DUAL Inverter Split AC (Copper, Super Convertible 6-in-1 Cooling, HD Filter with Anti-Virus Protectio...	This is a generic description for LG 1.5 Ton 5 Star AI DUAL Inverter Split AC (Copper, Super Convertible 6-in-1 Cooling, HD Filter with Anti-Virus Protectio....	46490	21	public/uploads/images/LG_1_5_Ton_5_Star_AI_DUAL_Inverter_Split_AC__Copper__Super_Convertible_6_in_1_Cooling__HD_Filter_with_Anti_Virus_Protectio___.jpg	2025-10-31 18:28:35.878969	2025-10-31 18:28:35.878969	\N
3	8	LG 1 Ton 4 Star Ai Dual Inverter Split Ac (Copper, Super Convertible 6-In-1 Cooling, Hd Filter With Anti Virus Protection,...	This is a generic description for LG 1 Ton 4 Star Ai Dual Inverter Split Ac (Copper, Super Convertible 6-In-1 Cooling, Hd Filter With Anti Virus Protection,....	34490	18	public/uploads/images/LG_1_Ton_4_Star_Ai_Dual_Inverter_Split_Ac__Copper__Super_Convertible_6_In_1_Cooling__Hd_Filter_With_Anti_Virus_Protection____.jpg	2025-10-31 18:28:35.971423	2025-10-31 18:28:35.971423	\N
4	21	LG 1.5 Ton 3 Star AI DUAL Inverter Split AC (Copper, Super Convertible 6-in-1 Cooling, HD Filter with Anti-Virus Protectio...	This is a generic description for LG 1.5 Ton 3 Star AI DUAL Inverter Split AC (Copper, Super Convertible 6-in-1 Cooling, HD Filter with Anti-Virus Protectio....	37990	45	public/uploads/images/LG_1_5_Ton_3_Star_AI_DUAL_Inverter_Split_AC__Copper__Super_Convertible_6_in_1_Cooling__HD_Filter_with_Anti_Virus_Protectio___.jpg	2025-10-31 18:28:36.050086	2025-10-31 18:28:36.050086	\N
5	11	Carrier 1.5 Ton 3 Star Inverter Split AC (Copper,ESTER Dxi, 4-in-1 Flexicool Inverter, 2022 Model,R32,White)	This is a generic description for Carrier 1.5 Ton 3 Star Inverter Split AC (Copper,ESTER Dxi, 4-in-1 Flexicool Inverter, 2022 Model,R32,White).	34490	12	public/uploads/images/Carrier_1_5_Ton_3_Star_Inverter_Split_AC__Copper_ESTER_Dxi__4_in_1_Flexicool_Inverter__2022_Model_R32_White_.jpg	2025-10-31 18:28:36.143781	2025-10-31 18:28:36.143781	\N
6	13	Voltas 1.4 Ton 3 Star Inverter Split AC(Copper, Adjustable Cooling, Anti-dust Filter, 2023 Model, 173V Vectra Platina, White)	This is a generic description for Voltas 1.4 Ton 3 Star Inverter Split AC(Copper, Adjustable Cooling, Anti-dust Filter, 2023 Model, 173V Vectra Platina, White).	31990	18	public/uploads/images/Voltas_1_4_Ton_3_Star_Inverter_Split_AC_Copper__Adjustable_Cooling__Anti_dust_Filter__2023_Model__173V_Vectra_Platina__White_.jpg	2025-10-31 18:28:36.234644	2025-10-31 18:28:36.234644	\N
7	16	Lloyd 1.0 Ton 3 Star Inverter Split Ac (5 In 1 Convertible, Copper, Anti-Viral + Pm 2.5 Filter, 2023 Model, White With Chr...	This is a generic description for Lloyd 1.0 Ton 3 Star Inverter Split Ac (5 In 1 Convertible, Copper, Anti-Viral + Pm 2.5 Filter, 2023 Model, White With Chr....	29999	15	public/uploads/images/Lloyd_1_0_Ton_3_Star_Inverter_Split_Ac__5_In_1_Convertible__Copper__Anti_Viral___Pm_2_5_Filter__2023_Model__White_With_Chr___.jpg	2025-10-31 18:28:36.328944	2025-10-31 18:28:36.328944	\N
8	14	Lloyd 1.5 Ton 5 Star Inverter Split Ac (5 In 1 Convertible, Copper, Anti-Viral + Pm 2.5 Filter, 2023 Model, White With Chr...	This is a generic description for Lloyd 1.5 Ton 5 Star Inverter Split Ac (5 In 1 Convertible, Copper, Anti-Viral + Pm 2.5 Filter, 2023 Model, White With Chr....	39990	7	public/uploads/images/Lloyd_1_5_Ton_5_Star_Inverter_Split_Ac__5_In_1_Convertible__Copper__Anti_Viral___Pm_2_5_Filter__2023_Model__White_With_Chr___.jpg	2025-10-31 18:28:36.418851	2025-10-31 18:28:36.418851	\N
9	10	Carrier 1 Ton 3 Star AI Flexicool Inverter Split AC (Copper, Convertible 4-in-1 Cooling,Dual Filtration with HD & PM 2.5 F...	This is a generic description for Carrier 1 Ton 3 Star AI Flexicool Inverter Split AC (Copper, Convertible 4-in-1 Cooling,Dual Filtration with HD & PM 2.5 F....	30990	16	public/uploads/images/Carrier_1_Ton_3_Star_AI_Flexicool_Inverter_Split_AC__Copper__Convertible_4_in_1_Cooling_Dual_Filtration_with_HD___PM_2_5_F___.jpg	2025-10-31 18:28:36.541338	2025-10-31 18:28:36.541338	\N
10	13	Voltas 1.5 Ton, 5 Star, Inverter Split AC(Copper, 4-in-1 Adjustable Mode, Anti-dust Filter, 2023 Model, 185V DAZJ, White)	This is a generic description for Voltas 1.5 Ton, 5 Star, Inverter Split AC(Copper, 4-in-1 Adjustable Mode, Anti-dust Filter, 2023 Model, 185V DAZJ, White).	37999	8	public/uploads/images/Voltas_1_5_Ton__5_Star__Inverter_Split_AC_Copper__4_in_1_Adjustable_Mode__Anti_dust_Filter__2023_Model__185V_DAZJ__White_.jpg	2025-10-31 18:28:36.635349	2025-10-31 18:28:36.635349	\N
11	6	Daikin 1 Ton 3 Star Inverter Split AC (Copper, PM 2.5 Filter, Triple Display, Dew Clean Technology, Coanda Airflow, 2023 M...	This is a generic description for Daikin 1 Ton 3 Star Inverter Split AC (Copper, PM 2.5 Filter, Triple Display, Dew Clean Technology, Coanda Airflow, 2023 M....	32990	41	public/uploads/images/Daikin_1_Ton_3_Star_Inverter_Split_AC__Copper__PM_2_5_Filter__Triple_Display__Dew_Clean_Technology__Coanda_Airflow__2023_M___.jpg	2025-10-31 18:28:36.729104	2025-10-31 18:28:36.729104	\N
12	4	Daikin 1.5 Ton 5 Star Inverter Split AC (Copper, PM 2.5 Filter, 2022 Model, MTKM50U, White)	This is a generic description for Daikin 1.5 Ton 5 Star Inverter Split AC (Copper, PM 2.5 Filter, 2022 Model, MTKM50U, White).	44990	46	public/uploads/images/Daikin_1_5_Ton_5_Star_Inverter_Split_AC__Copper__PM_2_5_Filter__2022_Model__MTKM50U__White_.jpg	2025-10-31 18:28:36.820921	2025-10-31 18:28:36.820921	\N
13	18	Panasonic 1.5 Ton 5 Star Wi-Fi Inverter Smart Split AC (Copper Condenser, 7 in 1 Convertible with additional AI Mode, 4 Wa...	This is a generic description for Panasonic 1.5 Ton 5 Star Wi-Fi Inverter Smart Split AC (Copper Condenser, 7 in 1 Convertible with additional AI Mode, 4 Wa....	45990	44	public/uploads/images/Panasonic_1_5_Ton_5_Star_Wi_Fi_Inverter_Smart_Split_AC__Copper_Condenser__7_in_1_Convertible_with_additional_AI_Mode__4_Wa___.jpg	2025-10-31 18:28:36.915095	2025-10-31 18:28:36.915095	\N
14	13	Carrier 1.5 Ton 5 Star AI Flexicool Inverter Split AC (Copper, Convertible 6-in-1 Cooling,Dual Filtration with HD & PM 2.5...	This is a generic description for Carrier 1.5 Ton 5 Star AI Flexicool Inverter Split AC (Copper, Convertible 6-in-1 Cooling,Dual Filtration with HD & PM 2.5....	41999	10	public/uploads/images/Carrier_1_5_Ton_5_Star_AI_Flexicool_Inverter_Split_AC__Copper__Convertible_6_in_1_Cooling_Dual_Filtration_with_HD___PM_2_5___.jpg	2025-10-31 18:28:37.024205	2025-10-31 18:28:37.024205	\N
15	3	Whirlpool 1.5 Ton 3 Star, Flexicool Inverter Split AC (Copper, Convertible 4-in-1 Cooling Mode, HD Filter 2023 Model, S3K1...	This is a generic description for Whirlpool 1.5 Ton 3 Star, Flexicool Inverter Split AC (Copper, Convertible 4-in-1 Cooling Mode, HD Filter 2023 Model, S3K1....	31990	7	public/uploads/images/Whirlpool_1_5_Ton_3_Star__Flexicool_Inverter_Split_AC__Copper__Convertible_4_in_1_Cooling_Mode__HD_Filter_2023_Model__S3K1___.jpg	2025-10-31 18:28:37.128104	2025-10-31 18:28:37.128104	\N
33	2	Bajaj Rex 500W Mixer Grinder with Nutri-Pro Feature, 3 Jars, White	This is a generic description for Bajaj Rex 500W Mixer Grinder with Nutri-Pro Feature, 3 Jars, White.	2099	7	public/uploads/images/Bajaj_Rex_500W_Mixer_Grinder_with_Nutri_Pro_Feature__3_Jars__White.jpg	2025-10-31 18:28:38.908248	2025-10-31 18:28:38.908248	\N
16	13	Samsung 1.5 Ton 3 Star Inverter Split AC (Copper, Convertible 5-in-1 Cooling Mode, Easy Filter Plus (Anti-Bacteria), 2023 ...	This is a generic description for Samsung 1.5 Ton 3 Star Inverter Split AC (Copper, Convertible 5-in-1 Cooling Mode, Easy Filter Plus (Anti-Bacteria), 2023 ....	35499	32	public/uploads/images/Samsung_1_5_Ton_3_Star_Inverter_Split_AC__Copper__Convertible_5_in_1_Cooling_Mode__Easy_Filter_Plus__Anti_Bacteria___2023____.jpg	2025-10-31 18:28:37.221352	2025-10-31 18:28:37.221352	\N
17	11	Lloyd 1.0 Ton 5 Star Inverter Split Ac (5 In 1 Convertible, Copper, Anti-Viral + Pm 2.5 Filter, 2023 Model, White With Chr...	This is a generic description for Lloyd 1.0 Ton 5 Star Inverter Split Ac (5 In 1 Convertible, Copper, Anti-Viral + Pm 2.5 Filter, 2023 Model, White With Chr....	34000	30	public/uploads/images/Lloyd_1_0_Ton_5_Star_Inverter_Split_Ac__5_In_1_Convertible__Copper__Anti_Viral___Pm_2_5_Filter__2023_Model__White_With_Chr___.jpg	2025-10-31 18:28:37.309011	2025-10-31 18:28:37.309011	\N
18	27	Godrej 1.5 Ton 5 Star 5-In-1 Convertible, Inverter Split AC (100% Copper, Heavy Duty Cooling at 52°C, 2023 Model,AC 1.5T E...	This is a generic description for Godrej 1.5 Ton 5 Star 5-In-1 Convertible, Inverter Split AC (100% Copper, Heavy Duty Cooling at 52°C, 2023 Model,AC 1.5T E....	37490	11	public/uploads/images/Godrej_1_5_Ton_5_Star_5_In_1_Convertible__Inverter_Split_AC__100__Copper__Heavy_Duty_Cooling_at_52__C__2023_Model_AC_1_5T_E___.jpg	2025-10-31 18:28:37.40884	2025-10-31 18:28:37.40884	\N
19	22	Godrej 1 Ton 3 Star Inverter Split Ac Model 2023 (100% Copper,5-In-1 Convertible, Ac 1T Ei 12Tinv3R32-Gwa Split, White)	This is a generic description for Godrej 1 Ton 3 Star Inverter Split Ac Model 2023 (100% Copper,5-In-1 Convertible, Ac 1T Ei 12Tinv3R32-Gwa Split, White).	29490	48	public/uploads/images/Godrej_1_Ton_3_Star_Inverter_Split_Ac_Model_2023__100__Copper_5_In_1_Convertible__Ac_1T_Ei_12Tinv3R32_Gwa_Split__White_.jpg	2025-10-31 18:28:37.515227	2025-10-31 18:28:37.515227	\N
20	24	Daikin 1.5 Ton 3 Star Inverter Split AC (Copper, PM 2.5 Filter, Triple Display, Dew Clean Technology, Coanda Airflow, MTKL...	This is a generic description for Daikin 1.5 Ton 3 Star Inverter Split AC (Copper, PM 2.5 Filter, Triple Display, Dew Clean Technology, Coanda Airflow, MTKL....	39499	30	public/uploads/images/Daikin_1_5_Ton_3_Star_Inverter_Split_AC__Copper__PM_2_5_Filter__Triple_Display__Dew_Clean_Technology__Coanda_Airflow__MTKL___.jpg	2025-10-31 18:28:37.606323	2025-10-31 18:28:37.606323	\N
21	28	Pigeon by Stovekraft Amaze Plus Electric Kettle (14289) with Stainless Steel Body, 1.5 litre, used for boiling Water, maki...	This is a generic description for Pigeon by Stovekraft Amaze Plus Electric Kettle (14289) with Stainless Steel Body, 1.5 litre, used for boiling Water, maki....	599	29	public/uploads/images/Pigeon_by_Stovekraft_Amaze_Plus_Electric_Kettle__14289__with_Stainless_Steel_Body__1_5_litre__used_for_boiling_Water__maki___.jpg	2025-10-31 18:28:37.717936	2025-10-31 18:28:37.717936	\N
22	25	Pigeon Polypropylene Mini Handy and Compact Chopper with 3 Blades for Effortlessly Chopping Vegetables and Fruits for Your...	This is a generic description for Pigeon Polypropylene Mini Handy and Compact Chopper with 3 Blades for Effortlessly Chopping Vegetables and Fruits for Your....	199	39	public/uploads/images/Pigeon_Polypropylene_Mini_Handy_and_Compact_Chopper_with_3_Blades_for_Effortlessly_Chopping_Vegetables_and_Fruits_for_Your___.jpg	2025-10-31 18:28:37.825098	2025-10-31 18:28:37.825098	\N
23	5	Glun Multipurpose Portable Electronic Digital Weighing Scale Weight Machine (10 Kg - with Back Light)	This is a generic description for Glun Multipurpose Portable Electronic Digital Weighing Scale Weight Machine (10 Kg - with Back Light).	199	35	public/uploads/images/Glun_Multipurpose_Portable_Electronic_Digital_Weighing_Scale_Weight_Machine__10_Kg___with_Back_Light_.jpg	2025-10-31 18:28:37.916088	2025-10-31 18:28:37.916088	\N
24	18	beatXP Kitchen Scale Multipurpose Portable Electronic Digital Weighing Scale | Weight Machine With Back light LCD Display...	This is a generic description for beatXP Kitchen Scale Multipurpose Portable Electronic Digital Weighing Scale | Weight Machine With Back light LCD Display....	299	23	public/uploads/images/beatXP_Kitchen_Scale_Multipurpose_Portable_Electronic_Digital_Weighing_Scale___Weight_Machine_With_Back_light_LCD_Display___.jpg	2025-10-31 18:28:38.009044	2025-10-31 18:28:38.009044	\N
25	12	Bajaj DX-6 1000W Dry Iron with Advance Soleplate and Anti-bacterial German Coating Technology, White	This is a generic description for Bajaj DX-6 1000W Dry Iron with Advance Soleplate and Anti-bacterial German Coating Technology, White.	625	45	public/uploads/images/Bajaj_DX_6_1000W_Dry_Iron_with_Advance_Soleplate_and_Anti_bacterial_German_Coating_Technology__White.jpg	2025-10-31 18:28:38.103434	2025-10-31 18:28:38.103434	\N
26	1	Bajaj Frore 1200 mm Ceiling Fan (Brown)	This is a generic description for Bajaj Frore 1200 mm Ceiling Fan (Brown).	1349	22	public/uploads/images/Bajaj_Frore_1200_mm_Ceiling_Fan__Brown_.jpg	2025-10-31 18:28:38.192696	2025-10-31 18:28:38.192696	\N
27	9	Kuber Industries Nylon Mesh Laundry Basket|Sturdy Material & Durable Handles|Netted Lightweight Laundry Bag (Assorted)	This is a generic description for Kuber Industries Nylon Mesh Laundry Basket|Sturdy Material & Durable Handles|Netted Lightweight Laundry Bag (Assorted).	92	43	public/uploads/images/Kuber_Industries_Nylon_Mesh_Laundry_Basket_Sturdy_Material___Durable_Handles_Netted_Lightweight_Laundry_Bag__Assorted_.jpg	2025-10-31 18:28:38.317101	2025-10-31 18:28:38.317101	\N
28	10	Prestige Electric Kettle PKOSS - 1500watts, Steel (1.5Ltr), Black	This is a generic description for Prestige Electric Kettle PKOSS - 1500watts, Steel (1.5Ltr), Black.	699	36	public/uploads/images/Prestige_Electric_Kettle_PKOSS___1500watts__Steel__1_5Ltr___Black.jpg	2025-10-31 18:28:38.408078	2025-10-31 18:28:38.408078	\N
29	6	NutriPro Juicer Mixer Grinder - Smoothie Maker - 500 Watts (3 Jar, Silver)	This is a generic description for NutriPro Juicer Mixer Grinder - Smoothie Maker - 500 Watts (3 Jar, Silver).	1990	10	public/uploads/images/NutriPro_Juicer_Mixer_Grinder___Smoothie_Maker___500_Watts__3_Jar__Silver_.jpg	2025-10-31 18:28:38.501201	2025-10-31 18:28:38.501201	\N
30	12	Philips GC1905 1440-Watt Steam Iron with Spray (Blue)	This is a generic description for Philips GC1905 1440-Watt Steam Iron with Spray (Blue).	1699	42	public/uploads/images/Philips_GC1905_1440_Watt_Steam_Iron_with_Spray__Blue_.jpg	2025-10-31 18:28:38.594218	2025-10-31 18:28:38.594218	\N
31	21	Lifelong LLMG23 Power Pro 500-Watt Mixer Grinder with 3 Jars (Liquidizing, Wet Grinding and Chutney Jar), Stainless Steel ...	This is a generic description for Lifelong LLMG23 Power Pro 500-Watt Mixer Grinder with 3 Jars (Liquidizing, Wet Grinding and Chutney Jar), Stainless Steel ....	1329	40	public/uploads/images/Lifelong_LLMG23_Power_Pro_500_Watt_Mixer_Grinder_with_3_Jars__Liquidizing__Wet_Grinding_and_Chutney_Jar___Stainless_Steel____.jpg	2025-10-31 18:28:38.687703	2025-10-31 18:28:38.687703	\N
32	19	Bajaj PX 97 Torque New 36L Personal Air Cooler for home with DuraMarine Pump (2-Yr Warranty), Turbo Fan Technology, Powerf...	This is a generic description for Bajaj PX 97 Torque New 36L Personal Air Cooler for home with DuraMarine Pump (2-Yr Warranty), Turbo Fan Technology, Powerf....	5799	35	public/uploads/images/Bajaj_PX_97_Torque_New_36L_Personal_Air_Cooler_for_home_with_DuraMarine_Pump__2_Yr_Warranty___Turbo_Fan_Technology__Powerf___.jpg	2025-10-31 18:28:38.780114	2025-10-31 18:28:38.780114	\N
128	11	NPRC Unisex Wool Cap (436_Multicolor_M)	This is a generic description for NPRC Unisex Wool Cap (436_Multicolor_M).	149	41	public/uploads/images/NPRC_Unisex_Wool_Cap__436_Multicolor_M_.jpg	2025-10-31 18:28:47.020773	2025-10-31 18:28:47.020773	\N
34	4	USHA Armor AR1100WB 1100 W Dry Iron with Black Weilburger Soleplate (Purple)	This is a generic description for USHA Armor AR1100WB 1100 W Dry Iron with Black Weilburger Soleplate (Purple).	549	22	public/uploads/images/USHA_Armor_AR1100WB_1100_W_Dry_Iron_with_Black_Weilburger_Soleplate__Purple_.jpg	2025-10-31 18:28:39.000443	2025-10-31 18:28:39.000443	\N
35	16	Philips Viva Collection HD4928/01 2100-Watt Induction Cooktop with Feather Touch Sensor and Crystal Glass Plate (Black)	This is a generic description for Philips Viva Collection HD4928/01 2100-Watt Induction Cooktop with Feather Touch Sensor and Crystal Glass Plate (Black).	3099	47	public/uploads/images/Philips_Viva_Collection_HD4928_01_2100_Watt_Induction_Cooktop_with_Feather_Touch_Sensor_and_Crystal_Glass_Plate__Black_.jpg	2025-10-31 18:28:39.090479	2025-10-31 18:28:39.090479	\N
36	14	PrettyKrafts Laundry Basket for clothes with Lid & Handles, Toys Organiser, 75 Ltr Black & Grey	This is a generic description for PrettyKrafts Laundry Basket for clothes with Lid & Handles, Toys Organiser, 75 Ltr Black & Grey.	289	44	public/uploads/images/PrettyKrafts_Laundry_Basket_for_clothes_with_Lid___Handles__Toys_Organiser__75_Ltr_Black___Grey.jpg	2025-10-31 18:28:39.186512	2025-10-31 18:28:39.186512	\N
37	1	Butterfly EKN 1.5-Litre Electric Kettle (Silver with Black)	This is a generic description for Butterfly EKN 1.5-Litre Electric Kettle (Silver with Black).	649	40	public/uploads/images/Butterfly_EKN_1_5_Litre_Electric_Kettle__Silver_with_Black_.jpg	2025-10-31 18:28:39.274405	2025-10-31 18:28:39.274405	\N
38	10	Pigeon by Stovekraft Cruise 1800 watt Induction Cooktop (Black)	This is a generic description for Pigeon by Stovekraft Cruise 1800 watt Induction Cooktop (Black).	1689	5	public/uploads/images/Pigeon_by_Stovekraft_Cruise_1800_watt_Induction_Cooktop__Black_.jpg	2025-10-31 18:28:39.372293	2025-10-31 18:28:39.372293	\N
39	16	Pigeon Healthifry Digital Air Fryer, 360° High Speed Air Circulation Technology 1200 W with Non-Stick 4.2 L Basket - Green	This is a generic description for Pigeon Healthifry Digital Air Fryer, 360° High Speed Air Circulation Technology 1200 W with Non-Stick 4.2 L Basket - Green.	3529	29	public/uploads/images/Pigeon_Healthifry_Digital_Air_Fryer__360___High_Speed_Air_Circulation_Technology_1200_W_with_Non_Stick_4_2_L_Basket___Green.jpg	2025-10-31 18:28:39.462412	2025-10-31 18:28:39.462412	\N
40	13	Bajaj Majesty DX-11 1000W Dry Iron with Advance Soleplate and Anti-bacterial German Coating Technology, White and Blue	This is a generic description for Bajaj Majesty DX-11 1000W Dry Iron with Advance Soleplate and Anti-bacterial German Coating Technology, White and Blue.	599	39	public/uploads/images/Bajaj_Majesty_DX_11_1000W_Dry_Iron_with_Advance_Soleplate_and_Anti_bacterial_German_Coating_Technology__White_and_Blue.jpg	2025-10-31 18:28:39.559859	2025-10-31 18:28:39.559859	\N
41	8	Redmi 10 Power (Power Black, 8GB RAM, 128GB Storage)	This is a generic description for Redmi 10 Power (Power Black, 8GB RAM, 128GB Storage).	10999	33	public/uploads/images/Redmi_10_Power__Power_Black__8GB_RAM__128GB_Storage_.jpg	2025-10-31 18:28:39.656732	2025-10-31 18:28:39.656732	\N
42	29	OnePlus Nord CE 2 Lite 5G (Blue Tide, 6GB RAM, 128GB Storage)	This is a generic description for OnePlus Nord CE 2 Lite 5G (Blue Tide, 6GB RAM, 128GB Storage).	18999	46	public/uploads/images/OnePlus_Nord_CE_2_Lite_5G__Blue_Tide__6GB_RAM__128GB_Storage_.jpg	2025-10-31 18:28:39.762438	2025-10-31 18:28:39.762438	\N
43	28	OnePlus Bullets Z2 Bluetooth Wireless in Ear Earphones with Mic, Bombastic Bass - 12.4 Mm Drivers, 10 Mins Charge - 20 Hrs...	This is a generic description for OnePlus Bullets Z2 Bluetooth Wireless in Ear Earphones with Mic, Bombastic Bass - 12.4 Mm Drivers, 10 Mins Charge - 20 Hrs....	1999	48	public/uploads/images/OnePlus_Bullets_Z2_Bluetooth_Wireless_in_Ear_Earphones_with_Mic__Bombastic_Bass___12_4_Mm_Drivers__10_Mins_Charge___20_Hrs___.jpg	2025-10-31 18:28:39.870307	2025-10-31 18:28:39.870307	\N
44	19	Samsung Galaxy M33 5G (Mystique Green, 6GB, 128GB Storage) | 6000mAh Battery | Upto 12GB RAM with RAM Plus | Travel Adapte...	This is a generic description for Samsung Galaxy M33 5G (Mystique Green, 6GB, 128GB Storage) | 6000mAh Battery | Upto 12GB RAM with RAM Plus | Travel Adapte....	15999	39	public/uploads/images/Samsung_Galaxy_M33_5G__Mystique_Green__6GB__128GB_Storage____6000mAh_Battery___Upto_12GB_RAM_with_RAM_Plus___Travel_Adapte___.jpg	2025-10-31 18:28:39.966608	2025-10-31 18:28:39.966608	\N
45	26	OnePlus Nord CE 2 Lite 5G (Black Dusk, 6GB RAM, 128GB Storage)	This is a generic description for OnePlus Nord CE 2 Lite 5G (Black Dusk, 6GB RAM, 128GB Storage).	18999	38	public/uploads/images/OnePlus_Nord_CE_2_Lite_5G__Black_Dusk__6GB_RAM__128GB_Storage_.jpg	2025-10-31 18:28:40.068699	2025-10-31 18:28:40.068699	\N
46	18	Redmi 10 Power (Sporty Orange, 8GB RAM, 128GB Storage)	This is a generic description for Redmi 10 Power (Sporty Orange, 8GB RAM, 128GB Storage).	10999	34	public/uploads/images/Redmi_10_Power__Sporty_Orange__8GB_RAM__128GB_Storage_.jpg	2025-10-31 18:28:40.192717	2025-10-31 18:28:40.192717	\N
47	21	boAt Airdopes 141 Bluetooth Truly Wireless in Ear Earbuds with mic, 42H Playtime, Beast Mode(Low Latency Upto 80ms) for Ga...	This is a generic description for boAt Airdopes 141 Bluetooth Truly Wireless in Ear Earbuds with mic, 42H Playtime, Beast Mode(Low Latency Upto 80ms) for Ga....	1299	41	public/uploads/images/boAt_Airdopes_141_Bluetooth_Truly_Wireless_in_Ear_Earbuds_with_mic__42H_Playtime__Beast_Mode_Low_Latency_Upto_80ms__for_Ga___.jpg	2025-10-31 18:28:40.299471	2025-10-31 18:28:40.299471	\N
48	4	Apple 20W USB-C Power Adapter (for iPhone, iPad & AirPods)	This is a generic description for Apple 20W USB-C Power Adapter (for iPhone, iPad & AirPods).	1589	35	public/uploads/images/Apple_20W_USB_C_Power_Adapter__for_iPhone__iPad___AirPods_.jpg	2025-10-31 18:28:40.364888	2025-10-31 18:28:40.364888	\N
49	4	Fire-Boltt Ninja Call Pro Plus 1.83" Smart Watch with Bluetooth Calling, AI Voice Assistance, 100 Sports Modes IP67 Ratin...	This is a generic description for Fire-Boltt Ninja Call Pro Plus 1.83" Smart Watch with Bluetooth Calling, AI Voice Assistance, 100 Sports Modes IP67 Ratin....	1799	15	public/uploads/images/Fire_Boltt_Ninja_Call_Pro_Plus_1_83__Smart_Watch_with_Bluetooth_Calling__AI_Voice_Assistance__100_Sports_Modes_IP67_Ratin___.jpg	2025-10-31 18:28:40.431911	2025-10-31 18:28:40.431911	\N
50	25	Samsung Galaxy M33 5G (Emerald Brown, 6GB, 128GB Storage) | 6000mAh Battery | Upto 12GB RAM with RAM Plus | Travel Adapter...	This is a generic description for Samsung Galaxy M33 5G (Emerald Brown, 6GB, 128GB Storage) | 6000mAh Battery | Upto 12GB RAM with RAM Plus | Travel Adapter....	15999	44	public/uploads/images/Samsung_Galaxy_M33_5G__Emerald_Brown__6GB__128GB_Storage____6000mAh_Battery___Upto_12GB_RAM_with_RAM_Plus___Travel_Adapter___.jpg	2025-10-31 18:28:40.500224	2025-10-31 18:28:40.500224	\N
51	15	realme narzo 50A Prime (Flash Black, 4GB RAM+64GB Storage) Full High Definition+ Display |50MP AI Triple Camera| Charger I...	This is a generic description for realme narzo 50A Prime (Flash Black, 4GB RAM+64GB Storage) Full High Definition+ Display |50MP AI Triple Camera| Charger I....	9749	10	public/uploads/images/realme_narzo_50A_Prime__Flash_Black__4GB_RAM_64GB_Storage__Full_High_Definition__Display__50MP_AI_Triple_Camera__Charger_I___.jpg	2025-10-31 18:28:40.568741	2025-10-31 18:28:40.568741	\N
69	5	Maggi 2-Minute Masala Instant Noodles, 420 grams Pouch	This is a generic description for Maggi 2-Minute Masala Instant Noodles, 420 grams Pouch.	0	14	public/uploads/images/Maggi_2_Minute_Masala_Instant_Noodles__420_grams_Pouch.jpg	2025-10-31 18:28:41.789842	2025-10-31 18:28:41.789842	\N
52	22	Redmi A1 (Light Blue, 2GB RAM, 32GB Storage) | Segment Best AI Dual Cam | 5000mAh Battery | Leather Texture Design | Andro...	This is a generic description for Redmi A1 (Light Blue, 2GB RAM, 32GB Storage) | Segment Best AI Dual Cam | 5000mAh Battery | Leather Texture Design | Andro....	5899	34	public/uploads/images/Redmi_A1__Light_Blue__2GB_RAM__32GB_Storage____Segment_Best_AI_Dual_Cam___5000mAh_Battery___Leather_Texture_Design___Andro___.jpg	2025-10-31 18:28:40.635831	2025-10-31 18:28:40.635831	\N
53	29	OnePlus Nord CE 2 Lite 5G (Blue Tide, 8GB RAM, 128GB Storage)	This is a generic description for OnePlus Nord CE 2 Lite 5G (Blue Tide, 8GB RAM, 128GB Storage).	20999	28	public/uploads/images/OnePlus_Nord_CE_2_Lite_5G__Blue_Tide__8GB_RAM__128GB_Storage_.jpg	2025-10-31 18:28:40.69195	2025-10-31 18:28:40.69195	\N
54	9	boAt Airdopes Atom 81 True Wireless in Ear Earbuds with Upto 50H Playtime, Quad Mics ENx Tech, 13MM Drivers, Beast Mode(50...	This is a generic description for boAt Airdopes Atom 81 True Wireless in Ear Earbuds with Upto 50H Playtime, Quad Mics ENx Tech, 13MM Drivers, Beast Mode(50....	1299	40	public/uploads/images/boAt_Airdopes_Atom_81_True_Wireless_in_Ear_Earbuds_with_Upto_50H_Playtime__Quad_Mics_ENx_Tech__13MM_Drivers__Beast_Mode_50___.jpg	2025-10-31 18:28:40.759834	2025-10-31 18:28:40.759834	\N
55	5	boAt Airdopes 141 Bluetooth Truly Wireless in Ear Earbuds with 42H Playtime, Beast Mode(Low Latency Upto 80ms) for Gaming,...	This is a generic description for boAt Airdopes 141 Bluetooth Truly Wireless in Ear Earbuds with 42H Playtime, Beast Mode(Low Latency Upto 80ms) for Gaming,....	1299	9	public/uploads/images/boAt_Airdopes_141_Bluetooth_Truly_Wireless_in_Ear_Earbuds_with_42H_Playtime__Beast_Mode_Low_Latency_Upto_80ms__for_Gaming____.jpg	2025-10-31 18:28:40.828764	2025-10-31 18:28:40.828764	\N
56	21	boAt BassHeads 100 in-Ear Wired Headphones with Mic (Black)	This is a generic description for boAt BassHeads 100 in-Ear Wired Headphones with Mic (Black).	399	19	public/uploads/images/boAt_BassHeads_100_in_Ear_Wired_Headphones_with_Mic__Black_.jpg	2025-10-31 18:28:40.900832	2025-10-31 18:28:40.900832	\N
57	13	boAt Rockerz 330 Bluetooth Wireless in Ear Earphones with mic, Upto 30 Hours Playtime, ASAP Charge, Signature Sound, Dual ...	This is a generic description for boAt Rockerz 330 Bluetooth Wireless in Ear Earphones with mic, Upto 30 Hours Playtime, ASAP Charge, Signature Sound, Dual ....	1099	49	public/uploads/images/boAt_Rockerz_330_Bluetooth_Wireless_in_Ear_Earphones_with_mic__Upto_30_Hours_Playtime__ASAP_Charge__Signature_Sound__Dual____.jpg	2025-10-31 18:28:40.974588	2025-10-31 18:28:40.974588	\N
58	30	Lapster 5-in-1 Multi-Function Laptop Cleaning Brush/Keyboard Cleaning kit/Gadget Cleaning kit Gap Duster Key-Cap Puller fo...	This is a generic description for Lapster 5-in-1 Multi-Function Laptop Cleaning Brush/Keyboard Cleaning kit/Gadget Cleaning kit Gap Duster Key-Cap Puller fo....	97	30	public/uploads/images/Lapster_5_in_1_Multi_Function_Laptop_Cleaning_Brush_Keyboard_Cleaning_kit_Gadget_Cleaning_kit_Gap_Duster_Key_Cap_Puller_fo___.jpg	2025-10-31 18:28:41.042927	2025-10-31 18:28:41.042927	\N
59	8	boAt Wave Call Smart Watch, Smart Talk with Advanced Dedicated Bluetooth Calling Chip, 1.69 HD Display with 550 NITS & 70%...	This is a generic description for boAt Wave Call Smart Watch, Smart Talk with Advanced Dedicated Bluetooth Calling Chip, 1.69 HD Display with 550 NITS & 70%....	1999	47	public/uploads/images/boAt_Wave_Call_Smart_Watch__Smart_Talk_with_Advanced_Dedicated_Bluetooth_Calling_Chip__1_69_HD_Display_with_550_NITS___70____.jpg	2025-10-31 18:28:41.109011	2025-10-31 18:28:41.109011	\N
60	24	OnePlus Bullets Z2 Bluetooth Wireless in Ear Earphones with Mic, Bombastic Bass - 12.4 Mm Drivers, 10 Mins Charge - 20 Hrs...	This is a generic description for OnePlus Bullets Z2 Bluetooth Wireless in Ear Earphones with Mic, Bombastic Bass - 12.4 Mm Drivers, 10 Mins Charge - 20 Hrs....	1999	12	public/uploads/images/OnePlus_Bullets_Z2_Bluetooth_Wireless_in_Ear_Earphones_with_Mic__Bombastic_Bass___12_4_Mm_Drivers__10_Mins_Charge___20_Hrs___.jpg	2025-10-31 18:28:41.17744	2025-10-31 18:28:41.17744	\N
61	11	Godrej aer Matic Kit (Machine + 1 Refill) - Automatic Room Fresheners with Flexi Control Spray | Violet Valley Bloom | 220...	This is a generic description for Godrej aer Matic Kit (Machine + 1 Refill) - Automatic Room Fresheners with Flexi Control Spray | Violet Valley Bloom | 220....	466	24	public/uploads/images/Godrej_aer_Matic_Kit__Machine___1_Refill____Automatic_Room_Fresheners_with_Flexi_Control_Spray___Violet_Valley_Bloom___220___.jpg	2025-10-31 18:28:41.246802	2025-10-31 18:28:41.246802	\N
62	25	Presto! Oxo-Biodegradable Garbage Bags, Large (24 x 32 inches) - 15 bags/roll (Pack of 6, Black)	This is a generic description for Presto! Oxo-Biodegradable Garbage Bags, Large (24 x 32 inches) - 15 bags/roll (Pack of 6, Black).	349	8	public/uploads/images/Presto__Oxo_Biodegradable_Garbage_Bags__Large__24_x_32_inches____15_bags_roll__Pack_of_6__Black_.jpg	2025-10-31 18:28:41.313297	2025-10-31 18:28:41.313297	\N
63	26	Happilo 100% Natural Premium 200g Whole Cashews | Whole Crunchy Cashew | Premium Kaju nuts | Nutritious & Delicious | Glut...	This is a generic description for Happilo 100% Natural Premium 200g Whole Cashews | Whole Crunchy Cashew | Premium Kaju nuts | Nutritious & Delicious | Glut....	199	34	public/uploads/images/Happilo_100__Natural_Premium_200g_Whole_Cashews___Whole_Crunchy_Cashew___Premium_Kaju_nuts___Nutritious___Delicious___Glut___.jpg	2025-10-31 18:28:41.38305	2025-10-31 18:28:41.38305	\N
64	5	beatXP Kitchen Scale Multipurpose Portable Electronic Digital Weighing Scale | Weight Machine With Back light LCD Display...	This is a generic description for beatXP Kitchen Scale Multipurpose Portable Electronic Digital Weighing Scale | Weight Machine With Back light LCD Display....	399	12	public/uploads/images/beatXP_Kitchen_Scale_Multipurpose_Portable_Electronic_Digital_Weighing_Scale___Weight_Machine_With_Back_light_LCD_Display___.jpg	2025-10-31 18:28:41.451428	2025-10-31 18:28:41.451428	\N
65	17	Dettol Antiseptic Liquid for First Aid , Surface Disinfection and Personal Hygiene , 1000ml	This is a generic description for Dettol Antiseptic Liquid for First Aid , Surface Disinfection and Personal Hygiene , 1000ml.	342	46	public/uploads/images/Dettol_Antiseptic_Liquid_for_First_Aid___Surface_Disinfection_and_Personal_Hygiene___1000ml.jpg	2025-10-31 18:28:41.520342	2025-10-31 18:28:41.520342	\N
66	7	Scotch Double Sided Heavy Duty Tape(1m holds 4.5Kgs) for indoor hanging applications (Photo frames, Mirrors, Key Holders, ...	This is a generic description for Scotch Double Sided Heavy Duty Tape(1m holds 4.5Kgs) for indoor hanging applications (Photo frames, Mirrors, Key Holders, ....	144	19	public/uploads/images/Scotch_Double_Sided_Heavy_Duty_Tape_1m_holds_4_5Kgs__for_indoor_hanging_applications__Photo_frames__Mirrors__Key_Holders_____.jpg	2025-10-31 18:28:41.585357	2025-10-31 18:28:41.585357	\N
67	3	Good knight Gold Flash, Mosquito Repellent Refill | 45ml each (Pack of 4)	This is a generic description for Good knight Gold Flash, Mosquito Repellent Refill | 45ml each (Pack of 4).	275	50	public/uploads/images/Good_knight_Gold_Flash__Mosquito_Repellent_Refill___45ml_each__Pack_of_4_.jpg	2025-10-31 18:28:41.654637	2025-10-31 18:28:41.654637	\N
68	24	Bajaj DX-6 1000W Dry Iron with Advance Soleplate and Anti-bacterial German Coating Technology, White	This is a generic description for Bajaj DX-6 1000W Dry Iron with Advance Soleplate and Anti-bacterial German Coating Technology, White.	625	6	public/uploads/images/Bajaj_DX_6_1000W_Dry_Iron_with_Advance_Soleplate_and_Anti_bacterial_German_Coating_Technology__White.jpg	2025-10-31 18:28:41.72174	2025-10-31 18:28:41.72174	\N
70	13	STRIFF Adjustable Laptop Tabletop Stand Patented Riser Ventilated Portable Foldable Compatible with MacBook Notebook Table...	This is a generic description for STRIFF Adjustable Laptop Tabletop Stand Patented Riser Ventilated Portable Foldable Compatible with MacBook Notebook Table....	389	48	public/uploads/images/STRIFF_Adjustable_Laptop_Tabletop_Stand_Patented_Riser_Ventilated_Portable_Foldable_Compatible_with_MacBook_Notebook_Table___.jpg	2025-10-31 18:28:41.857334	2025-10-31 18:28:41.857334	\N
71	24	Scotch-Brite 2-in-1 Bucket Spin Mop (Green, 2 Refills), 4 Pcs	This is a generic description for Scotch-Brite 2-in-1 Bucket Spin Mop (Green, 2 Refills), 4 Pcs.	1075	8	public/uploads/images/Scotch_Brite_2_in_1_Bucket_Spin_Mop__Green__2_Refills___4_Pcs.jpg	2025-10-31 18:28:41.928716	2025-10-31 18:28:41.928716	\N
72	16	Tosaa Dry Fruit Cutter, Slicer, Grinder, Chocolate Cutter and Butter Slicer with 3 in 1 Blade, Almonds, Cashews- Color May...	This is a generic description for Tosaa Dry Fruit Cutter, Slicer, Grinder, Chocolate Cutter and Butter Slicer with 3 in 1 Blade, Almonds, Cashews- Color May....	90	30	public/uploads/images/Tosaa_Dry_Fruit_Cutter__Slicer__Grinder__Chocolate_Cutter_and_Butter_Slicer_with_3_in_1_Blade__Almonds__Cashews__Color_May___.jpg	2025-10-31 18:28:41.997693	2025-10-31 18:28:41.997693	\N
73	19	Dettol Skincare Moisturizing Bathing Soap Bar With Glycerine (Buy 4 Get 1 Free - 125G Each), Combo Offer On Bath Soap	This is a generic description for Dettol Skincare Moisturizing Bathing Soap Bar With Glycerine (Buy 4 Get 1 Free - 125G Each), Combo Offer On Bath Soap.	282	35	public/uploads/images/Dettol_Skincare_Moisturizing_Bathing_Soap_Bar_With_Glycerine__Buy_4_Get_1_Free___125G_Each___Combo_Offer_On_Bath_Soap.jpg	2025-10-31 18:28:42.06212	2025-10-31 18:28:42.06212	\N
74	18	Involve Your Senses One Musk Organic Car Perfume Bar, Involve Your Senses Strong Fiber Air Freshener to Freshen'up Your Ca...	This is a generic description for Involve Your Senses One Musk Organic Car Perfume Bar, Involve Your Senses Strong Fiber Air Freshener to Freshen'up Your Ca....	307	28	public/uploads/images/Involve_Your_Senses_One_Musk_Organic_Car_Perfume_Bar__Involve_Your_Senses_Strong_Fiber_Air_Freshener_to_Freshen_up_Your_Ca___.jpg	2025-10-31 18:28:42.128029	2025-10-31 18:28:42.128029	\N
75	29	Sunfeast Dark Fantasy Choco Fills, 300g, Original Filled Cookies with Choco Crème	This is a generic description for Sunfeast Dark Fantasy Choco Fills, 300g, Original Filled Cookies with Choco Crème.	139	31	public/uploads/images/Sunfeast_Dark_Fantasy_Choco_Fills__300g__Original_Filled_Cookies_with_Choco_Cr__me.jpg	2025-10-31 18:28:42.199334	2025-10-31 18:28:42.199334	\N
76	20	Recron Certified Dream Fibre Pillow (16X24, Fiber;Microfiber, White, Pack Of 2)	This is a generic description for Recron Certified Dream Fibre Pillow (16X24, Fiber;Microfiber, White, Pack Of 2).	429	10	public/uploads/images/Recron_Certified_Dream_Fibre_Pillow__16X24__Fiber_Microfiber__White__Pack_Of_2_.jpg	2025-10-31 18:28:42.263582	2025-10-31 18:28:42.263582	\N
77	10	Dettol Liquid Disinfectant for Floor Cleaner, Surface Disinfection , Personal Hygiene (Lime Fresh , 1L)	This is a generic description for Dettol Liquid Disinfectant for Floor Cleaner, Surface Disinfection , Personal Hygiene (Lime Fresh , 1L).	305	14	public/uploads/images/Dettol_Liquid_Disinfectant_for_Floor_Cleaner__Surface_Disinfection___Personal_Hygiene__Lime_Fresh___1L_.jpg	2025-10-31 18:28:42.329821	2025-10-31 18:28:42.329821	\N
78	19	Scotch-Brite Rubber Heavy Duty Hand gloves for Dishwashing, gardening, kitchen cleaning ( Inner cotton lining for comfor...	This is a generic description for Scotch-Brite Rubber Heavy Duty Hand gloves for Dishwashing, gardening, kitchen cleaning ( Inner cotton lining for comfor....	155	13	public/uploads/images/Scotch_Brite_Rubber_Heavy_Duty_Hand_gloves_for_Dishwashing__gardening__kitchen_cleaning___Inner_cotton_lining_for_comfor___.jpg	2025-10-31 18:28:42.398313	2025-10-31 18:28:42.398313	\N
79	18	GM 3060 E-Book 4 + 1 Power Strip 240 Volts with Master Switch, Indicator, Safety Shutter & 4 International sockets, Red & ...	This is a generic description for GM 3060 E-Book 4 + 1 Power Strip 240 Volts with Master Switch, Indicator, Safety Shutter & 4 International sockets, Red & ....	459	49	public/uploads/images/GM_3060_E_Book_4___1_Power_Strip_240_Volts_with_Master_Switch__Indicator__Safety_Shutter___4_International_sockets__Red______.jpg	2025-10-31 18:28:42.464798	2025-10-31 18:28:42.464798	\N
80	24	Wakefit Height Adjustable Hollow Fibre Sleeping Pillow with Zip | Set of 2 (White and Grey,  27 x 16 Inches) 3 Months Warr...	This is a generic description for Wakefit Height Adjustable Hollow Fibre Sleeping Pillow with Zip | Set of 2 (White and Grey,  27 x 16 Inches) 3 Months Warr....	788	25	public/uploads/images/Wakefit_Height_Adjustable_Hollow_Fibre_Sleeping_Pillow_with_Zip___Set_of_2__White_and_Grey____27_x_16_Inches__3_Months_Warr___.jpg	2025-10-31 18:28:42.531197	2025-10-31 18:28:42.531197	\N
81	18	Meat Up Chicken Flavour Real Chicken Dog Biscuit For All Life Stages, 1kg (Buy 1 Get 1 Free)	This is a generic description for Meat Up Chicken Flavour Real Chicken Dog Biscuit For All Life Stages, 1kg (Buy 1 Get 1 Free).	328	6	public/uploads/images/Meat_Up_Chicken_Flavour_Real_Chicken_Dog_Biscuit_For_All_Life_Stages__1kg__Buy_1_Get_1_Free_.jpg	2025-10-31 18:28:42.599869	2025-10-31 18:28:42.599869	\N
82	16	Purepet Ocean Fish Adult Dry Cat Food, 1.2kg	This is a generic description for Purepet Ocean Fish Adult Dry Cat Food, 1.2kg.	179	32	public/uploads/images/Purepet_Ocean_Fish_Adult_Dry_Cat_Food__1_2kg.jpg	2025-10-31 18:28:42.665686	2025-10-31 18:28:42.665686	\N
83	19	Purepet Mackerel Adult Dry Cat Food, 1.2 kg	This is a generic description for Purepet Mackerel Adult Dry Cat Food, 1.2 kg.	185	38	public/uploads/images/Purepet_Mackerel_Adult_Dry_Cat_Food__1_2_kg.jpg	2025-10-31 18:28:42.731499	2025-10-31 18:28:42.731499	\N
84	14	Drools Chicken and Egg Adult Dry Dog Food, 3 kg with Free 1.2 kg	This is a generic description for Drools Chicken and Egg Adult Dry Dog Food, 3 kg with Free 1.2 kg.	615	43	public/uploads/images/Drools_Chicken_and_Egg_Adult_Dry_Dog_Food__3_kg_with_Free_1_2_kg.jpg	2025-10-31 18:28:42.799314	2025-10-31 18:28:42.799314	\N
85	22	Pedigree Adult Dry Dog Food, Chicken & Vegetables Flavour, 3kg Pack	This is a generic description for Pedigree Adult Dry Dog Food, Chicken & Vegetables Flavour, 3kg Pack.	696	36	public/uploads/images/Pedigree_Adult_Dry_Dog_Food__Chicken___Vegetables_Flavour__3kg_Pack.jpg	2025-10-31 18:28:42.868083	2025-10-31 18:28:42.868083	\N
86	12	Pedigree Adult Wet Dog Food, Chicken and Liver Chunks Flavour in Gravy with Vegetables, 15 Pouches (15 x 70g)	This is a generic description for Pedigree Adult Wet Dog Food, Chicken and Liver Chunks Flavour in Gravy with Vegetables, 15 Pouches (15 x 70g).	660	12	public/uploads/images/Pedigree_Adult_Wet_Dog_Food__Chicken_and_Liver_Chunks_Flavour_in_Gravy_with_Vegetables__15_Pouches__15_x_70g_.jpg	2025-10-31 18:28:42.938745	2025-10-31 18:28:42.938745	\N
87	25	Pedigree Puppy Dry Dog Food, Chicken & Milk, 3kg Pack	This is a generic description for Pedigree Puppy Dry Dog Food, Chicken & Milk, 3kg Pack.	646	12	public/uploads/images/Pedigree_Puppy_Dry_Dog_Food__Chicken___Milk__3kg_Pack.jpg	2025-10-31 18:28:43.00852	2025-10-31 18:28:43.00852	\N
88	28	Drools Absolute Calcium Bone Jar, Dog Treats For All Life Stages - 40 Pieces (600g)	This is a generic description for Drools Absolute Calcium Bone Jar, Dog Treats For All Life Stages - 40 Pieces (600g).	391	31	public/uploads/images/Drools_Absolute_Calcium_Bone_Jar__Dog_Treats_For_All_Life_Stages___40_Pieces__600g_.jpg	2025-10-31 18:28:43.07517	2025-10-31 18:28:43.07517	\N
89	1	Drools Chicken and Egg Puppy Dry Dog Food, 3kg with Free 1.2kg	This is a generic description for Drools Chicken and Egg Puppy Dry Dog Food, 3kg with Free 1.2kg.	594	36	public/uploads/images/Drools_Chicken_and_Egg_Puppy_Dry_Dog_Food__3kg_with_Free_1_2kg.jpg	2025-10-31 18:28:43.193695	2025-10-31 18:28:43.193695	\N
90	22	Drools Optimum Performance Adult Dry Dog Food, Chicken Flavor, 10kg	This is a generic description for Drools Optimum Performance Adult Dry Dog Food, Chicken Flavor, 10kg.	1231	47	public/uploads/images/Drools_Optimum_Performance_Adult_Dry_Dog_Food__Chicken_Flavor__10kg.jpg	2025-10-31 18:28:43.299269	2025-10-31 18:28:43.299269	\N
91	13	Drools Adult(+1 year) Dry Cat Food, Ocean Fish, 3 kg + 1.2 kg Free	This is a generic description for Drools Adult(+1 year) Dry Cat Food, Ocean Fish, 3 kg + 1.2 kg Free.	764	48	public/uploads/images/Drools_Adult__1_year__Dry_Cat_Food__Ocean_Fish__3_kg___1_2_kg_Free.jpg	2025-10-31 18:28:43.366231	2025-10-31 18:28:43.366231	\N
92	24	Pedigree Puppy Wet Dog Food, Chicken in Gravy with Vegetables, 15 Pouches (15 x 70g)	This is a generic description for Pedigree Puppy Wet Dog Food, Chicken in Gravy with Vegetables, 15 Pouches (15 x 70g).	0	42	public/uploads/images/Pedigree_Puppy_Wet_Dog_Food__Chicken_in_Gravy_with_Vegetables__15_Pouches__15_x_70g_.jpg	2025-10-31 18:28:43.433977	2025-10-31 18:28:43.433977	\N
93	26	Purepet Clumping Lavender Fragrance Cat Litter (For multiple cats), 5kg	This is a generic description for Purepet Clumping Lavender Fragrance Cat Litter (For multiple cats), 5kg.	281	44	public/uploads/images/Purepet_Clumping_Lavender_Fragrance_Cat_Litter__For_multiple_cats___5kg.jpg	2025-10-31 18:28:43.501319	2025-10-31 18:28:43.501319	\N
94	8	Purepet Chicken & Vegetable Adult Dry Dog Food, 20kg	This is a generic description for Purepet Chicken & Vegetable Adult Dry Dog Food, 20kg.	2023	49	public/uploads/images/Purepet_Chicken___Vegetable_Adult_Dry_Dog_Food__20kg.jpg	2025-10-31 18:28:43.568061	2025-10-31 18:28:43.568061	\N
95	5	Drools Adult Wet Dog Food, Real Chicken and Chicken Liver Chunks in Gravy, 24 Pouches (24 x 150g)	This is a generic description for Drools Adult Wet Dog Food, Real Chicken and Chicken Liver Chunks in Gravy, 24 Pouches (24 x 150g).	714	41	public/uploads/images/Drools_Adult_Wet_Dog_Food__Real_Chicken_and_Chicken_Liver_Chunks_in_Gravy__24_Pouches__24_x_150g_.jpg	2025-10-31 18:28:43.643949	2025-10-31 18:28:43.643949	\N
96	12	Whiskas Adult Dry Cat Food (1+ Years), Ocean Fish Flavour, 3kg Pack	This is a generic description for Whiskas Adult Dry Cat Food (1+ Years), Ocean Fish Flavour, 3kg Pack.	901	23	public/uploads/images/Whiskas_Adult_Dry_Cat_Food__1__Years___Ocean_Fish_Flavour__3kg_Pack.jpg	2025-10-31 18:28:43.749752	2025-10-31 18:28:43.749752	\N
97	4	Whiskas Kitten Dry Cat Food (2-12 Months), Ocean Fish with Milk Flavour, 3kg Pack	This is a generic description for Whiskas Kitten Dry Cat Food (2-12 Months), Ocean Fish with Milk Flavour, 3kg Pack.	1003	29	public/uploads/images/Whiskas_Kitten_Dry_Cat_Food__2_12_Months___Ocean_Fish_with_Milk_Flavour__3kg_Pack.jpg	2025-10-31 18:28:43.817122	2025-10-31 18:28:43.817122	\N
98	29	Pet Pattern Advance Cat Litter 10 KGS Litter 99.99% Dust Free	This is a generic description for Pet Pattern Advance Cat Litter 10 KGS Litter 99.99% Dust Free.	666	35	public/uploads/images/Pet_Pattern_Advance_Cat_Litter_10_KGS_Litter_99_99__Dust_Free.jpg	2025-10-31 18:28:44.894176	2025-10-31 18:28:44.894176	\N
99	24	Whiskas Adult Wet Cat Food (1+Years), Salmon in Gravy Flavour, 12 Pouches (12 x 85g)	This is a generic description for Whiskas Adult Wet Cat Food (1+Years), Salmon in Gravy Flavour, 12 Pouches (12 x 85g).	432	48	public/uploads/images/Whiskas_Adult_Wet_Cat_Food__1_Years___Salmon_in_Gravy_Flavour__12_Pouches__12_x_85g_.jpg	2025-10-31 18:28:44.965852	2025-10-31 18:28:44.965852	\N
100	1	Whiskas Kitten Wet Cat Food (2-12 Months), Tuna in Jelly Flavour, 12 Pouches (12 x 85g)	This is a generic description for Whiskas Kitten Wet Cat Food (2-12 Months), Tuna in Jelly Flavour, 12 Pouches (12 x 85g).	432	10	public/uploads/images/Whiskas_Kitten_Wet_Cat_Food__2_12_Months___Tuna_in_Jelly_Flavour__12_Pouches__12_x_85g_.jpg	2025-10-31 18:28:45.039929	2025-10-31 18:28:45.039929	\N
101	5	Aqualogica Glow+ Dewy Sunscreen SPF 50 PA+++ For UVA/B & Blue Light Protection, for Glowing & Well Protected Skin, Cream, 50G	This is a generic description for Aqualogica Glow+ Dewy Sunscreen SPF 50 PA+++ For UVA/B & Blue Light Protection, for Glowing & Well Protected Skin, Cream, 50G.	351	13	public/uploads/images/Aqualogica_Glow__Dewy_Sunscreen_SPF_50_PA____For_UVA_B___Blue_Light_Protection__for_Glowing___Well_Protected_Skin__Cream__50G.jpg	2025-10-31 18:28:45.107756	2025-10-31 18:28:45.107756	\N
102	22	MARVIK Soft Silicone Adjustable Band Strap Compatible for Oneplus Smart Band & Oppo Smart Band	This is a generic description for MARVIK Soft Silicone Adjustable Band Strap Compatible for Oneplus Smart Band & Oppo Smart Band.	249	17	public/uploads/images/MARVIK_Soft_Silicone_Adjustable_Band_Strap_Compatible_for_Oneplus_Smart_Band___Oppo_Smart_Band.jpg	2025-10-31 18:28:45.177348	2025-10-31 18:28:45.177348	\N
103	15	108 Panchatantra Stories for Children (Illustrated) - Story Book for Kids - Moral Stories - Bedtime Stories - 3 Years to 1...	This is a generic description for 108 Panchatantra Stories for Children (Illustrated) - Story Book for Kids - Moral Stories - Bedtime Stories - 3 Years to 1....	125	38	public/uploads/images/108_Panchatantra_Stories_for_Children__Illustrated____Story_Book_for_Kids___Moral_Stories___Bedtime_Stories___3_Years_to_1___.jpg	2025-10-31 18:28:45.246415	2025-10-31 18:28:45.246415	\N
104	8	Black and White and Blue: Adult Cinema From the Victorian Age to the VCR	This is a generic description for Black and White and Blue: Adult Cinema From the Victorian Age to the VCR.	0	27	public/uploads/images/Black_and_White_and_Blue__Adult_Cinema_From_the_Victorian_Age_to_the_VCR.jpg	2025-10-31 18:28:45.316269	2025-10-31 18:28:45.316269	\N
105	9	SAFARI 15 Ltrs Sea Blue Casual/School/College Backpack (DAYPACKNEO15CBSEB)	This is a generic description for SAFARI 15 Ltrs Sea Blue Casual/School/College Backpack (DAYPACKNEO15CBSEB).	299	32	public/uploads/images/SAFARI_15_Ltrs_Sea_Blue_Casual_School_College_Backpack__DAYPACKNEO15CBSEB_.jpg	2025-10-31 18:28:45.384473	2025-10-31 18:28:45.384473	\N
106	13	The Derma Co 1% Hyaluronic Sunscreen Aqua Ultra Light Gel with SPF 50 PA++++ For Broad Spectrum, UV A, UV B & Blue Light P...	This is a generic description for The Derma Co 1% Hyaluronic Sunscreen Aqua Ultra Light Gel with SPF 50 PA++++ For Broad Spectrum, UV A, UV B & Blue Light P....	448	26	public/uploads/images/The_Derma_Co_1__Hyaluronic_Sunscreen_Aqua_Ultra_Light_Gel_with_SPF_50_PA_____For_Broad_Spectrum__UV_A__UV_B___Blue_Light_P___.jpg	2025-10-31 18:28:45.45428	2025-10-31 18:28:45.45428	\N
107	1	Noise ColorFit Pulse Grand Smart Watch with 1.69"(4.29cm) HD Display, 60 Sports Modes, 150 Watch Faces, Fast Charge, Spo2,...	This is a generic description for Noise ColorFit Pulse Grand Smart Watch with 1.69"(4.29cm) HD Display, 60 Sports Modes, 150 Watch Faces, Fast Charge, Spo2,....	1299	43	public/uploads/images/Noise_ColorFit_Pulse_Grand_Smart_Watch_with_1_69__4_29cm__HD_Display__60_Sports_Modes__150_Watch_Faces__Fast_Charge__Spo2____.jpg	2025-10-31 18:28:45.526075	2025-10-31 18:28:45.526075	\N
108	5	New Fastrack Reflex Beat+ 1.69” UltraVU Display|500 Nits Brightness|60 Sports Modes|24*7 Heart Rate Monitor|SpO2 Monitor|S...	This is a generic description for New Fastrack Reflex Beat+ 1.69” UltraVU Display|500 Nits Brightness|60 Sports Modes|24*7 Heart Rate Monitor|SpO2 Monitor|S....	1695	23	public/uploads/images/New_Fastrack_Reflex_Beat__1_69____UltraVU_Display_500_Nits_Brightness_60_Sports_Modes_24_7_Heart_Rate_Monitor_SpO2_Monitor_S___.jpg	2025-10-31 18:28:45.600522	2025-10-31 18:28:45.600522	\N
109	22	Soundproof Earmuffs, Anti-Noise Earmuffs Lightweight Compact Adjustment Foldable for Worker for for Shooter(Green)	This is a generic description for Soundproof Earmuffs, Anti-Noise Earmuffs Lightweight Compact Adjustment Foldable for Worker for for Shooter(Green).	3619	8	public/uploads/images/Soundproof_Earmuffs__Anti_Noise_Earmuffs_Lightweight_Compact_Adjustment_Foldable_for_Worker_for_for_Shooter_Green_.jpg	2025-10-31 18:28:45.668268	2025-10-31 18:28:45.668268	\N
110	4	ZORBES® Dust Cover for SONY PS5 Console, Dust Proof Cover Protective Case Anti Scratch Waterproof Case for Sony PlayStatio...	This is a generic description for ZORBES® Dust Cover for SONY PS5 Console, Dust Proof Cover Protective Case Anti Scratch Waterproof Case for Sony PlayStatio....	939	49	public/uploads/images/ZORBES___Dust_Cover_for_SONY_PS5_Console__Dust_Proof_Cover_Protective_Case_Anti_Scratch_Waterproof_Case_for_Sony_PlayStatio___.jpg	2025-10-31 18:28:45.733389	2025-10-31 18:28:45.733389	\N
111	21	Phonic Reader (Illustrated) (Set of 6 Books) - Story Book for Kids - Bedtime Stories - 2 Years to 6 Years Old - Read Aloud...	This is a generic description for Phonic Reader (Illustrated) (Set of 6 Books) - Story Book for Kids - Bedtime Stories - 2 Years to 6 Years Old - Read Aloud....	151	33	public/uploads/images/Phonic_Reader__Illustrated___Set_of_6_Books____Story_Book_for_Kids___Bedtime_Stories___2_Years_to_6_Years_Old___Read_Aloud___.jpg	2025-10-31 18:28:45.80743	2025-10-31 18:28:45.80743	\N
112	25	Brado Jewellery Multi Wearing Heart Necklace 4 Heart Magnetic Rose Gold Necklace Pendant Heart Toggle Necklace Diamond Wom...	This is a generic description for Brado Jewellery Multi Wearing Heart Necklace 4 Heart Magnetic Rose Gold Necklace Pendant Heart Toggle Necklace Diamond Wom....	187	30	public/uploads/images/Brado_Jewellery_Multi_Wearing_Heart_Necklace_4_Heart_Magnetic_Rose_Gold_Necklace_Pendant_Heart_Toggle_Necklace_Diamond_Wom___.jpg	2025-10-31 18:28:45.876049	2025-10-31 18:28:45.876049	\N
113	27	Skybags Brat Black 46 Cms Casual Backpack	This is a generic description for Skybags Brat Black 46 Cms Casual Backpack.	659	45	public/uploads/images/Skybags_Brat_Black_46_Cms_Casual_Backpack.jpg	2025-10-31 18:28:45.946614	2025-10-31 18:28:45.946614	\N
114	5	Amazon Brand - Solimo 3 Ply Toilet Paper/Tissue Roll - 12 Rolls (160 Pulls Per Roll)	This is a generic description for Amazon Brand - Solimo 3 Ply Toilet Paper/Tissue Roll - 12 Rolls (160 Pulls Per Roll).	289	12	public/uploads/images/Amazon_Brand___Solimo_3_Ply_Toilet_Paper_Tissue_Roll___12_Rolls__160_Pulls_Per_Roll_.jpg	2025-10-31 18:28:46.013666	2025-10-31 18:28:46.013666	\N
115	20	NAPA HIDE Tan Crunch Leather Wallet for Men	This is a generic description for NAPA HIDE Tan Crunch Leather Wallet for Men.	299	18	public/uploads/images/NAPA_HIDE_Tan_Crunch_Leather_Wallet_for_Men.jpg	2025-10-31 18:28:46.078185	2025-10-31 18:28:46.078185	\N
116	20	Polyester Bag, Lightweight Backpack Bag Handbag Home Storage Tool for Birthdays(AA801)	This is a generic description for Polyester Bag, Lightweight Backpack Bag Handbag Home Storage Tool for Birthdays(AA801).	2694	33	public/uploads/images/Polyester_Bag__Lightweight_Backpack_Bag_Handbag_Home_Storage_Tool_for_Birthdays_AA801_.jpg	2025-10-31 18:28:46.179466	2025-10-31 18:28:46.179466	\N
117	30	Philips GC1905 1440-Watt Steam Iron with Spray (Blue)	This is a generic description for Philips GC1905 1440-Watt Steam Iron with Spray (Blue).	1699	17	public/uploads/images/Philips_GC1905_1440_Watt_Steam_Iron_with_Spray__Blue_.jpg	2025-10-31 18:28:46.249789	2025-10-31 18:28:46.249789	\N
118	23	TIMEWEAR Analog Day Date Functioning Stainless Steel Chain Watch for Men	This is a generic description for TIMEWEAR Analog Day Date Functioning Stainless Steel Chain Watch for Men.	319	13	public/uploads/images/TIMEWEAR_Analog_Day_Date_Functioning_Stainless_Steel_Chain_Watch_for_Men.jpg	2025-10-31 18:28:46.347104	2025-10-31 18:28:46.347104	\N
119	29	Jumbo Colouring Book - Activity Colouring Book for 3 to 5 years old kids - Gift to children for painting, drawing and colo...	This is a generic description for Jumbo Colouring Book - Activity Colouring Book for 3 to 5 years old kids - Gift to children for painting, drawing and colo....	98	5	public/uploads/images/Jumbo_Colouring_Book___Activity_Colouring_Book_for_3_to_5_years_old_kids___Gift_to_children_for_painting__drawing_and_colo___.jpg	2025-10-31 18:28:46.415485	2025-10-31 18:28:46.415485	\N
120	5	Cetaphil Face Wash Gentle Skin Cleanser for Dry to Normal, Sensitive Skin, 125 ml Hydrating Face Wash with Niacinamide, Vi...	This is a generic description for Cetaphil Face Wash Gentle Skin Cleanser for Dry to Normal, Sensitive Skin, 125 ml Hydrating Face Wash with Niacinamide, Vi....	283	32	public/uploads/images/Cetaphil_Face_Wash_Gentle_Skin_Cleanser_for_Dry_to_Normal__Sensitive_Skin__125_ml_Hydrating_Face_Wash_with_Niacinamide__Vi___.jpg	2025-10-31 18:28:46.480853	2025-10-31 18:28:46.480853	\N
121	25	EIO New Born Baby Gift Set -13 Piecess (Pink)	This is a generic description for EIO New Born Baby Gift Set -13 Piecess (Pink).	649	35	public/uploads/images/EIO_New_Born_Baby_Gift_Set__13_Piecess__Pink_.jpg	2025-10-31 18:28:46.547118	2025-10-31 18:28:46.547118	\N
122	20	exciting Lives - Vintage Motorbike Pocket Watch Keychain - Gift for Birthday, Anniversary - for Brother, Boyfriend, Friend...	This is a generic description for exciting Lives - Vintage Motorbike Pocket Watch Keychain - Gift for Birthday, Anniversary - for Brother, Boyfriend, Friend....	485	23	public/uploads/images/exciting_Lives___Vintage_Motorbike_Pocket_Watch_Keychain___Gift_for_Birthday__Anniversary___for_Brother__Boyfriend__Friend___.jpg	2025-10-31 18:28:46.614089	2025-10-31 18:28:46.614089	\N
123	13	Jewel string by Bk arts Evil Eye Baby Nazaria adjustable (1pair) Size for newborn baby to 3 year child girl boy (unisex) n...	This is a generic description for Jewel string by Bk arts Evil Eye Baby Nazaria adjustable (1pair) Size for newborn baby to 3 year child girl boy (unisex) n....	249	42	public/uploads/images/Jewel_string_by_Bk_arts_Evil_Eye_Baby_Nazaria_adjustable__1pair__Size_for_newborn_baby_to_3_year_child_girl_boy__unisex__n___.jpg	2025-10-31 18:28:46.68087	2025-10-31 18:28:46.68087	\N
124	18	Superminis Unisex-baby's Bootie	This is a generic description for Superminis Unisex-baby's Bootie.	350	26	public/uploads/images/Superminis_Unisex_baby_s_Bootie.jpg	2025-10-31 18:28:46.747452	2025-10-31 18:28:46.747452	\N
125	20	My Newborn Baby Mittens Caps Gloves and Booty Combo Set - Pair of 3 (Assorted Colours, 0-3 Months) | Unisex Booty Set | Du...	This is a generic description for My Newborn Baby Mittens Caps Gloves and Booty Combo Set - Pair of 3 (Assorted Colours, 0-3 Months) | Unisex Booty Set | Du....	299	26	public/uploads/images/My_Newborn_Baby_Mittens_Caps_Gloves_and_Booty_Combo_Set___Pair_of_3__Assorted_Colours__0_3_Months____Unisex_Booty_Set___Du___.jpg	2025-10-31 18:28:46.820942	2025-10-31 18:28:46.820942	\N
126	8	DHRUVS COLLECTION 92.5 Pure Silver Black Beads Crystal Nazariya Bracelet for Baby Boys & Girls - Set of 2	This is a generic description for DHRUVS COLLECTION 92.5 Pure Silver Black Beads Crystal Nazariya Bracelet for Baby Boys & Girls - Set of 2.	440	49	public/uploads/images/DHRUVS_COLLECTION_92_5_Pure_Silver_Black_Beads_Crystal_Nazariya_Bracelet_for_Baby_Boys___Girls___Set_of_2.jpg	2025-10-31 18:28:46.886886	2025-10-31 18:28:46.886886	\N
127	17	Bold N Elegant - Be Bold Inside & Elegant Outside Kid's Cotton T-Shirt	This is a generic description for Bold N Elegant - Be Bold Inside & Elegant Outside Kid's Cotton T-Shirt.	549	8	public/uploads/images/Bold_N_Elegant___Be_Bold_Inside___Elegant_Outside_Kid_s_Cotton_T_Shirt.jpg	2025-10-31 18:28:46.953652	2025-10-31 18:28:46.953652	\N
129	25	SooWoo® Boy’s Anti-Skid Grip Cotton Socks	This is a generic description for SooWoo® Boy’s Anti-Skid Grip Cotton Socks.	699	8	public/uploads/images/SooWoo___Boy___s_Anti_Skid_Grip_Cotton_Socks.jpg	2025-10-31 18:28:47.091671	2025-10-31 18:28:47.091671	\N
130	30	Coolz Kids Chu-Chu Sound Musical First Walking Sandals C-06 for Baby Boys and Baby Girls Age 12-24 Months	This is a generic description for Coolz Kids Chu-Chu Sound Musical First Walking Sandals C-06 for Baby Boys and Baby Girls Age 12-24 Months.	349	33	public/uploads/images/Coolz_Kids_Chu_Chu_Sound_Musical_First_Walking_Sandals_C_06_for_Baby_Boys_and_Baby_Girls_Age_12_24_Months.jpg	2025-10-31 18:28:47.160095	2025-10-31 18:28:47.160095	\N
131	8	vaghbhatt baby hair band Multi-Colour Nylon Lace Head Band For Girls, Hairbands, Ribbon Boutique, Elastic Bow Bowknot for ...	This is a generic description for vaghbhatt baby hair band Multi-Colour Nylon Lace Head Band For Girls, Hairbands, Ribbon Boutique, Elastic Bow Bowknot for ....	299	50	public/uploads/images/vaghbhatt_baby_hair_band_Multi_Colour_Nylon_Lace_Head_Band_For_Girls__Hairbands__Ribbon_Boutique__Elastic_Bow_Bowknot_for____.jpg	2025-10-31 18:28:47.230078	2025-10-31 18:28:47.230078	\N
132	22	LuvLap 100% Cotton Baby Caps, Mittens and Booties Combo Set for 0-6 Months - Pack of 2 (Assorted)	This is a generic description for LuvLap 100% Cotton Baby Caps, Mittens and Booties Combo Set for 0-6 Months - Pack of 2 (Assorted).	0	45	public/uploads/images/LuvLap_100__Cotton_Baby_Caps__Mittens_and_Booties_Combo_Set_for_0_6_Months___Pack_of_2__Assorted_.jpg	2025-10-31 18:28:47.298631	2025-10-31 18:28:47.298631	\N
133	23	Kids Fitness Tracker Watch for Girls Boys, Digital Watch with Alarm Clock, Stopwatch, Sleep Monitor, No App Sport Watches ...	This is a generic description for Kids Fitness Tracker Watch for Girls Boys, Digital Watch with Alarm Clock, Stopwatch, Sleep Monitor, No App Sport Watches ....	4227	22	public/uploads/images/Kids_Fitness_Tracker_Watch_for_Girls_Boys__Digital_Watch_with_Alarm_Clock__Stopwatch__Sleep_Monitor__No_App_Sport_Watches____.jpg	2025-10-31 18:28:47.368432	2025-10-31 18:28:47.368432	\N
134	2	CHIU Chu-Chu Black Shoes with Double Strap for Baby Boys & Baby Girls	This is a generic description for CHIU Chu-Chu Black Shoes with Double Strap for Baby Boys & Baby Girls.	298	24	public/uploads/images/CHIU_Chu_Chu_Black_Shoes_with_Double_Strap_for_Baby_Boys___Baby_Girls.jpg	2025-10-31 18:28:47.46985	2025-10-31 18:28:47.46985	\N
135	23	Wearville New Born Baby Boy's & Baby Girls jabla Clothing Top Set(Multicolored),Pack of 10	This is a generic description for Wearville New Born Baby Boy's & Baby Girls jabla Clothing Top Set(Multicolored),Pack of 10.	499	11	public/uploads/images/Wearville_New_Born_Baby_Boy_s___Baby_Girls_jabla_Clothing_Top_Set_Multicolored__Pack_of_10.jpg	2025-10-31 18:28:47.541056	2025-10-31 18:28:47.541056	\N
136	15	DHRUVS COLLECTION Exclusive BIS Hallmarked 925 Pure Silver Evil Eye Baby Nazariya Bracelets With Black Crystal & Silver Be...	This is a generic description for DHRUVS COLLECTION Exclusive BIS Hallmarked 925 Pure Silver Evil Eye Baby Nazariya Bracelets With Black Crystal & Silver Be....	467	49	public/uploads/images/DHRUVS_COLLECTION_Exclusive_BIS_Hallmarked_925_Pure_Silver_Evil_Eye_Baby_Nazariya_Bracelets_With_Black_Crystal___Silver_Be___.jpg	2025-10-31 18:28:47.60893	2025-10-31 18:28:47.60893	\N
137	28	Luv Lap Liquid Cleanser, Anti-Bacterial, Food Grade, For Baby Bottles, Accessories and Vegetables, 1.5ltr	This is a generic description for Luv Lap Liquid Cleanser, Anti-Bacterial, Food Grade, For Baby Bottles, Accessories and Vegetables, 1.5ltr.	509	27	public/uploads/images/Luv_Lap_Liquid_Cleanser__Anti_Bacterial__Food_Grade__For_Baby_Bottles__Accessories_and_Vegetables__1_5ltr.jpg	2025-10-31 18:28:47.675701	2025-10-31 18:28:47.675701	\N
138	22	CUTEABLY unisex-baby Multicolored Booties - 6 Months (Set of 2 Pairs)	This is a generic description for CUTEABLY unisex-baby Multicolored Booties - 6 Months (Set of 2 Pairs).	279	18	public/uploads/images/CUTEABLY_unisex_baby_Multicolored_Booties___6_Months__Set_of_2_Pairs_.jpg	2025-10-31 18:28:47.742809	2025-10-31 18:28:47.742809	\N
139	26	DKNY Unisex-Child Stassi Menia (Little Big Kid) Platform	This is a generic description for DKNY Unisex-Child Stassi Menia (Little Big Kid) Platform.	0	35	public/uploads/images/DKNY_Unisex_Child_Stassi_Menia__Little_Big_Kid__Platform.jpg	2025-10-31 18:28:47.809998	2025-10-31 18:28:47.809998	\N
140	18	Li'l Cupid Regular Fit Hooded Fleece Sweatshirt for Kids Boys & Girls	This is a generic description for Li'l Cupid Regular Fit Hooded Fleece Sweatshirt for Kids Boys & Girls.	749	41	public/uploads/images/Li_l_Cupid_Regular_Fit_Hooded_Fleece_Sweatshirt_for_Kids_Boys___Girls.jpg	2025-10-31 18:28:47.879652	2025-10-31 18:28:47.879652	\N
141	5	Skybags Brat Black 46 Cms Casual Backpack	This is a generic description for Skybags Brat Black 46 Cms Casual Backpack.	659	50	public/uploads/images/Skybags_Brat_Black_46_Cms_Casual_Backpack.jpg	2025-10-31 18:28:47.932329	2025-10-31 18:28:47.932329	\N
142	3	SAFARI 15 Ltrs Sea Blue Casual/School/College Backpack (DAYPACKNEO15CBSEB)	This is a generic description for SAFARI 15 Ltrs Sea Blue Casual/School/College Backpack (DAYPACKNEO15CBSEB).	299	5	public/uploads/images/SAFARI_15_Ltrs_Sea_Blue_Casual_School_College_Backpack__DAYPACKNEO15CBSEB_.jpg	2025-10-31 18:28:47.985349	2025-10-31 18:28:47.985349	\N
143	12	Wesley Milestone 2.0 Casual Waterproof Laptop Backpack/Office Bag/School Bag/College Bag/Business Bag/Travel Backpack (Dim...	This is a generic description for Wesley Milestone 2.0 Casual Waterproof Laptop Backpack/Office Bag/School Bag/College Bag/Business Bag/Travel Backpack (Dim....	565	37	public/uploads/images/Wesley_Milestone_2_0_Casual_Waterproof_Laptop_Backpack_Office_Bag_School_Bag_College_Bag_Business_Bag_Travel_Backpack__Dim___.jpg	2025-10-31 18:28:48.055293	2025-10-31 18:28:48.055293	\N
144	25	Gear Aspire 30L Water Restant Office Laptop Bag/Backpack for Men/Women/(Black)	This is a generic description for Gear Aspire 30L Water Restant Office Laptop Bag/Backpack for Men/Women/(Black).	1131	14	public/uploads/images/Gear_Aspire_30L_Water_Restant_Office_Laptop_Bag_Backpack_for_Men_Women__Black_.jpg	2025-10-31 18:28:48.155823	2025-10-31 18:28:48.155823	\N
145	18	Genie Iridescence School Bag for Girls, 17 inch Backpack for Women, 3 compartments Water Resistant Stylish and Trendy Coll...	This is a generic description for Genie Iridescence School Bag for Girls, 17 inch Backpack for Women, 3 compartments Water Resistant Stylish and Trendy Coll....	899	35	public/uploads/images/Genie_Iridescence_School_Bag_for_Girls__17_inch_Backpack_for_Women__3_compartments_Water_Resistant_Stylish_and_Trendy_Coll___.jpg	2025-10-31 18:28:48.257984	2025-10-31 18:28:48.257984	\N
146	30	FUR JADEN Anti Theft Number Lock Backpack Bag with 15.6 Inch Laptop Compartment, USB Charging Port & Organizer Pocket for ...	This is a generic description for FUR JADEN Anti Theft Number Lock Backpack Bag with 15.6 Inch Laptop Compartment, USB Charging Port & Organizer Pocket for ....	689	29	public/uploads/images/FUR_JADEN_Anti_Theft_Number_Lock_Backpack_Bag_with_15_6_Inch_Laptop_Compartment__USB_Charging_Port___Organizer_Pocket_for____.jpg	2025-10-31 18:28:48.383137	2025-10-31 18:28:48.383137	\N
147	27	Safari Hitech 35 Ltrs Water Resistant Backpack - Blue, L (Hitech19Cbblu)	This is a generic description for Safari Hitech 35 Ltrs Water Resistant Backpack - Blue, L (Hitech19Cbblu).	999	11	public/uploads/images/Safari_Hitech_35_Ltrs_Water_Resistant_Backpack___Blue__L__Hitech19Cbblu_.jpg	2025-10-31 18:28:48.48404	2025-10-31 18:28:48.48404	\N
148	8	Half Moon 35 L Waterproof Laptop College School Office Bag Backpack for Men Women Boys Girls with 15.6 inch Padded Laptop ...	This is a generic description for Half Moon 35 L Waterproof Laptop College School Office Bag Backpack for Men Women Boys Girls with 15.6 inch Padded Laptop ....	689	28	public/uploads/images/Half_Moon_35_L_Waterproof_Laptop_College_School_Office_Bag_Backpack_for_Men_Women_Boys_Girls_with_15_6_inch_Padded_Laptop____.jpg	2025-10-31 18:28:48.574932	2025-10-31 18:28:48.574932	\N
149	11	Gear CarryOn 16L Foldable Water Resistant School Bag//Backpack/College Bag for Men/Women - Blue Black	This is a generic description for Gear CarryOn 16L Foldable Water Resistant School Bag//Backpack/College Bag for Men/Women - Blue Black.	189	10	public/uploads/images/Gear_CarryOn_16L_Foldable_Water_Resistant_School_Bag__Backpack_College_Bag_for_Men_Women___Blue_Black.jpg	2025-10-31 18:28:48.664844	2025-10-31 18:28:48.664844	\N
150	30	American Tourister VALEX BLUE LAPTOP BACKPACK 28 Ltrs,Volume, LAPTOP COMPARTMENT, BOTTLE POCKET, FRONT ORGANIZER	This is a generic description for American Tourister VALEX BLUE LAPTOP BACKPACK 28 Ltrs,Volume, LAPTOP COMPARTMENT, BOTTLE POCKET, FRONT ORGANIZER.	1299	20	public/uploads/images/American_Tourister_VALEX_BLUE_LAPTOP_BACKPACK_28_Ltrs_Volume__LAPTOP_COMPARTMENT__BOTTLE_POCKET__FRONT_ORGANIZER.jpg	2025-10-31 18:28:48.75721	2025-10-31 18:28:48.75721	\N
151	11	Genie Glitter Backpack for Women - 3 compartments, Laptop Bags for Girls, Stylish and Trendy College Backpacks for Girls, ...	This is a generic description for Genie Glitter Backpack for Women - 3 compartments, Laptop Bags for Girls, Stylish and Trendy College Backpacks for Girls, ....	1099	14	public/uploads/images/Genie_Glitter_Backpack_for_Women___3_compartments__Laptop_Bags_for_Girls__Stylish_and_Trendy_College_Backpacks_for_Girls_____.jpg	2025-10-31 18:28:48.875656	2025-10-31 18:28:48.875656	\N
152	5	Safari 15 Ltrs Cherry Red Casual/School/College Backpack (DAYPACKNEO15CBCRE)	This is a generic description for Safari 15 Ltrs Cherry Red Casual/School/College Backpack (DAYPACKNEO15CBCRE).	299	49	public/uploads/images/Safari_15_Ltrs_Cherry_Red_Casual_School_College_Backpack__DAYPACKNEO15CBCRE_.jpg	2025-10-31 18:28:48.962624	2025-10-31 18:28:48.962624	\N
153	5	American Tourister 32 Ltrs Blue Casual Backpack (AMT FIZZ SCH BAG 02 - BLUE)	This is a generic description for American Tourister 32 Ltrs Blue Casual Backpack (AMT FIZZ SCH BAG 02 - BLUE).	1099	44	public/uploads/images/American_Tourister_32_Ltrs_Blue_Casual_Backpack__AMT_FIZZ_SCH_BAG_02___BLUE_.jpg	2025-10-31 18:28:49.059168	2025-10-31 18:28:49.059168	\N
154	29	ADISA 15.6 inch Laptop Backpack Office Bag College Travel Back Pack 32 Ltrs (z-Navy Blue)	This is a generic description for ADISA 15.6 inch Laptop Backpack Office Bag College Travel Back Pack 32 Ltrs (z-Navy Blue).	499	10	public/uploads/images/ADISA_15_6_inch_Laptop_Backpack_Office_Bag_College_Travel_Back_Pack_32_Ltrs__z_Navy_Blue_.jpg	2025-10-31 18:28:49.151339	2025-10-31 18:28:49.151339	\N
155	20	Skybags Brat Sea Green 46 Cms Casual Backpack	This is a generic description for Skybags Brat Sea Green 46 Cms Casual Backpack.	659	5	public/uploads/images/Skybags_Brat_Sea_Green_46_Cms_Casual_Backpack.jpg	2025-10-31 18:28:49.257401	2025-10-31 18:28:49.257401	\N
156	7	Zipline Unisex casual polyester 36 L Backpack School Bag Women Men Boys Girls children Daypack College Bag Book School Spo...	This is a generic description for Zipline Unisex casual polyester 36 L Backpack School Bag Women Men Boys Girls children Daypack College Bag Book School Spo....	843	5	public/uploads/images/Zipline_Unisex_casual_polyester_36_L_Backpack_School_Bag_Women_Men_Boys_Girls_children_Daypack_College_Bag_Book_School_Spo___.jpg	2025-10-31 18:28:49.361118	2025-10-31 18:28:49.361118	\N
157	26	Genie Spray School Bag for Girls, 19 inch Backpack for Women, 3 compartments Water Resistant Stylish and Trendy College Ba...	This is a generic description for Genie Spray School Bag for Girls, 19 inch Backpack for Women, 3 compartments Water Resistant Stylish and Trendy College Ba....	999	35	public/uploads/images/Genie_Spray_School_Bag_for_Girls__19_inch_Backpack_for_Women__3_compartments_Water_Resistant_Stylish_and_Trendy_College_Ba___.jpg	2025-10-31 18:28:49.468075	2025-10-31 18:28:49.468075	\N
158	11	Mi Step Out 12 L Mini Backpack (Small Size, Dark Blue, Water Repellant)	This is a generic description for Mi Step Out 12 L Mini Backpack (Small Size, Dark Blue, Water Repellant).	299	27	public/uploads/images/Mi_Step_Out_12_L_Mini_Backpack__Small_Size__Dark_Blue__Water_Repellant_.jpg	2025-10-31 18:28:49.572861	2025-10-31 18:28:49.572861	\N
159	30	Genie Camellia School Bag for Girls, 17 inch Backpack for Women, 3 compartments Water Resistant Stylish and Trendy College...	This is a generic description for Genie Camellia School Bag for Girls, 17 inch Backpack for Women, 3 compartments Water Resistant Stylish and Trendy College....	915	38	public/uploads/images/Genie_Camellia_School_Bag_for_Girls__17_inch_Backpack_for_Women__3_compartments_Water_Resistant_Stylish_and_Trendy_College___.jpg	2025-10-31 18:28:49.680644	2025-10-31 18:28:49.680644	\N
160	1	FATMUG Laptop Bag For Men - Convertible Backpack For Office And Travel (Dark Grey,Oxford Fabric)	This is a generic description for FATMUG Laptop Bag For Men - Convertible Backpack For Office And Travel (Dark Grey,Oxford Fabric).	1499	49	public/uploads/images/FATMUG_Laptop_Bag_For_Men___Convertible_Backpack_For_Office_And_Travel__Dark_Grey_Oxford_Fabric_.jpg	2025-10-31 18:28:49.797286	2025-10-31 18:28:49.797286	\N
161	26	Electronic Spices 2.75 Inch 4ω (Ohm) 400w Max Power Dome Tweeter Speaker	This is a generic description for Electronic Spices 2.75 Inch 4ω (Ohm) 400w Max Power Dome Tweeter Speaker.	129	29	public/uploads/images/Electronic_Spices_2_75_Inch_4____Ohm__400w_Max_Power_Dome_Tweeter_Speaker.jpg	2025-10-31 18:28:49.89132	2025-10-31 18:28:49.89132	\N
162	21	ZQWINT Bluetooth Car Adapter, Mini USB Bluetooth 5.0 Transmitter Receiver Wireless 3.5mm Aux Jack Adapter Hands-Free Car K...	This is a generic description for ZQWINT Bluetooth Car Adapter, Mini USB Bluetooth 5.0 Transmitter Receiver Wireless 3.5mm Aux Jack Adapter Hands-Free Car K....	219	25	public/uploads/images/ZQWINT_Bluetooth_Car_Adapter__Mini_USB_Bluetooth_5_0_Transmitter_Receiver_Wireless_3_5mm_Aux_Jack_Adapter_Hands_Free_Car_K___.jpg	2025-10-31 18:28:49.997348	2025-10-31 18:28:49.997348	\N
163	30	PROTECTRON 6.35X32mm GLASS FUSE/INVERTER FUSE - 1A (Pack of 10)	This is a generic description for PROTECTRON 6.35X32mm GLASS FUSE/INVERTER FUSE - 1A (Pack of 10).	0	47	public/uploads/images/PROTECTRON_6_35X32mm_GLASS_FUSE_INVERTER_FUSE___1A__Pack_of_10_.jpg	2025-10-31 18:28:50.101608	2025-10-31 18:28:50.101608	\N
164	20	Cave Maruti Suzuki Male-Female Stereo Coupler Harness For All Suzuki Cars.	This is a generic description for Cave Maruti Suzuki Male-Female Stereo Coupler Harness For All Suzuki Cars..	582	45	public/uploads/images/Cave_Maruti_Suzuki_Male_Female_Stereo_Coupler_Harness_For_All_Suzuki_Cars_.jpg	2025-10-31 18:28:50.207868	2025-10-31 18:28:50.207868	\N
165	13	COVERBLACK Rubber Back Cover for Infinix X6815B / Zero 5G 2021 - Transparent	This is a generic description for COVERBLACK Rubber Back Cover for Infinix X6815B / Zero 5G 2021 - Transparent.	148	45	public/uploads/images/COVERBLACK_Rubber_Back_Cover_for_Infinix_X6815B___Zero_5G_2021___Transparent.jpg	2025-10-31 18:28:50.309935	2025-10-31 18:28:50.309935	\N
184	1	crocs Unisex Adult Slate Grey/Lime Punch Bayaband Clog 205089-0GX M9W11	This is a generic description for crocs Unisex Adult Slate Grey/Lime Punch Bayaband Clog 205089-0GX M9W11.	2377	40	public/uploads/images/crocs_Unisex_Adult_Slate_Grey_Lime_Punch_Bayaband_Clog_205089_0GX_M9W11.jpg	2025-10-31 18:28:51.964338	2025-10-31 18:28:51.964338	\N
166	14	Die Hard Dual Purpose 360-Degree Rotating Mobile Car Mount Holder Stand for Windscreen, Dashboard & Table Desk with Double...	This is a generic description for Die Hard Dual Purpose 360-Degree Rotating Mobile Car Mount Holder Stand for Windscreen, Dashboard & Table Desk with Double....	335	24	public/uploads/images/Die_Hard_Dual_Purpose_360_Degree_Rotating_Mobile_Car_Mount_Holder_Stand_for_Windscreen__Dashboard___Table_Desk_with_Double___.jpg	2025-10-31 18:28:50.418783	2025-10-31 18:28:50.418783	\N
167	2	ESPtronics 4.1 Amplifier Board 12v DC Home Theater Kit Board Amplifier Circuit with Bass Boost and Treble Support TDA2030 ...	This is a generic description for ESPtronics 4.1 Amplifier Board 12v DC Home Theater Kit Board Amplifier Circuit with Bass Boost and Treble Support TDA2030 ....	540	43	public/uploads/images/ESPtronics_4_1_Amplifier_Board_12v_DC_Home_Theater_Kit_Board_Amplifier_Circuit_with_Bass_Boost_and_Treble_Support_TDA2030____.jpg	2025-10-31 18:28:50.524966	2025-10-31 18:28:50.524966	\N
168	29	WEON® Tiny Subwoofer Preamp kit with Volume Control for Tight Bass | Low Pass Filter | Bass Board | Inbuilt Gain | DC Sing...	This is a generic description for WEON® Tiny Subwoofer Preamp kit with Volume Control for Tight Bass | Low Pass Filter | Bass Board | Inbuilt Gain | DC Sing....	313	12	public/uploads/images/WEON___Tiny_Subwoofer_Preamp_kit_with_Volume_Control_for_Tight_Bass___Low_Pass_Filter___Bass_Board___Inbuilt_Gain___DC_Sing___.jpg	2025-10-31 18:28:50.626554	2025-10-31 18:28:50.626554	\N
169	9	jiaruixin 6 Volt Kids Ride On Car Charger, 6V Battery Charger for Kid Trax Toddler Quad Hello Kitty SUV Battery Supply Pow...	This is a generic description for jiaruixin 6 Volt Kids Ride On Car Charger, 6V Battery Charger for Kid Trax Toddler Quad Hello Kitty SUV Battery Supply Pow....	593	20	public/uploads/images/jiaruixin_6_Volt_Kids_Ride_On_Car_Charger__6V_Battery_Charger_for_Kid_Trax_Toddler_Quad_Hello_Kitty_SUV_Battery_Supply_Pow___.jpg	2025-10-31 18:28:50.717057	2025-10-31 18:28:50.717057	\N
170	6	Ceuta Retails Motorcycle Phone Holder with USB Charger 360 Rotation Bike Mobile Charger Fast Charging Bike Mobile Holder (...	This is a generic description for Ceuta Retails Motorcycle Phone Holder with USB Charger 360 Rotation Bike Mobile Charger Fast Charging Bike Mobile Holder (....	440	8	public/uploads/images/Ceuta_Retails_Motorcycle_Phone_Holder_with_USB_Charger_360_Rotation_Bike_Mobile_Charger_Fast_Charging_Bike_Mobile_Holder_____.jpg	2025-10-31 18:28:50.808643	2025-10-31 18:28:50.808643	\N
171	24	DHRUV-PRO CA-188 Multifunction LED Inverter for Backlight, DC LED Controller Board Controller Board, 12 Connectors, LED St...	This is a generic description for DHRUV-PRO CA-188 Multifunction LED Inverter for Backlight, DC LED Controller Board Controller Board, 12 Connectors, LED St....	328	8	public/uploads/images/DHRUV_PRO_CA_188_Multifunction_LED_Inverter_for_Backlight__DC_LED_Controller_Board_Controller_Board__12_Connectors__LED_St___.jpg	2025-10-31 18:28:50.899833	2025-10-31 18:28:50.899833	\N
172	21	xcluma M38 BLT 20M 4.2 5.0 MP3 Lossless Decoder Stereo Wireless Bluetooth Audio Receiver Board Module	This is a generic description for xcluma M38 BLT 20M 4.2 5.0 MP3 Lossless Decoder Stereo Wireless Bluetooth Audio Receiver Board Module.	349	7	public/uploads/images/xcluma_M38_BLT_20M_4_2_5_0_MP3_Lossless_Decoder_Stereo_Wireless_Bluetooth_Audio_Receiver_Board_Module.jpg	2025-10-31 18:28:51.004169	2025-10-31 18:28:51.004169	\N
173	16	R.J.VON - Mount,Mobile Phone Mount Bar for RE Himalayan BS4 2017-2021 Model	This is a generic description for R.J.VON - Mount,Mobile Phone Mount Bar for RE Himalayan BS4 2017-2021 Model.	664	11	public/uploads/images/R_J_VON___Mount_Mobile_Phone_Mount_Bar_for_RE_Himalayan_BS4_2017_2021_Model.jpg	2025-10-31 18:28:51.098451	2025-10-31 18:28:51.098451	\N
174	29	A2D Shark Fin Shape Decorative Roof Car Antenna Black For Tata Indigo Ecs	This is a generic description for A2D Shark Fin Shape Decorative Roof Car Antenna Black For Tata Indigo Ecs.	199	20	public/uploads/images/A2D_Shark_Fin_Shape_Decorative_Roof_Car_Antenna_Black_For_Tata_Indigo_Ecs.jpg	2025-10-31 18:28:51.200203	2025-10-31 18:28:51.200203	\N
175	5	Bumble Rainguard PVC Speakers Adapters for 6-6.5" Car Speaker (Pair)	This is a generic description for Bumble Rainguard PVC Speakers Adapters for 6-6.5" Car Speaker (Pair).	299	5	public/uploads/images/Bumble_Rainguard_PVC_Speakers_Adapters_for_6_6_5__Car_Speaker__Pair_.jpg	2025-10-31 18:28:51.290854	2025-10-31 18:28:51.290854	\N
176	22	Auto Pearl White Shark Fin Signal Receiver (AM/FM) Antenna Compatiable with - Verna Fluidic 4S	This is a generic description for Auto Pearl White Shark Fin Signal Receiver (AM/FM) Antenna Compatiable with - Verna Fluidic 4S.	499	49	public/uploads/images/Auto_Pearl_White_Shark_Fin_Signal_Receiver__AM_FM__Antenna_Compatiable_with___Verna_Fluidic_4S.jpg	2025-10-31 18:28:51.379195	2025-10-31 18:28:51.379195	\N
177	5	BOCXN Universal Magnet Phone Car Mount Holder for Windshield/Dashboard | Portable Pocket Sized | Lightweight | Travel Stan...	This is a generic description for BOCXN Universal Magnet Phone Car Mount Holder for Windshield/Dashboard | Portable Pocket Sized | Lightweight | Travel Stan....	199	24	public/uploads/images/BOCXN_Universal_Magnet_Phone_Car_Mount_Holder_for_Windshield_Dashboard___Portable_Pocket_Sized___Lightweight___Travel_Stan___.jpg	2025-10-31 18:28:51.475879	2025-10-31 18:28:51.475879	\N
178	29	JXL -T110 High Efficiency Dome Car Tweeter for Coaxial Car Speaker 360W MAX (Pair) Black	This is a generic description for JXL -T110 High Efficiency Dome Car Tweeter for Coaxial Car Speaker 360W MAX (Pair) Black.	699	12	public/uploads/images/JXL__T110_High_Efficiency_Dome_Car_Tweeter_for_Coaxial_Car_Speaker_360W_MAX__Pair__Black.jpg	2025-10-31 18:28:51.539097	2025-10-31 18:28:51.539097	\N
179	20	SPYKART Car Rearview Mirror Phone Holder 360 Degree Extendable and Retractable, Universal 360° Car Rearview Mirror Mobile ...	This is a generic description for SPYKART Car Rearview Mirror Phone Holder 360 Degree Extendable and Retractable, Universal 360° Car Rearview Mirror Mobile ....	399	5	public/uploads/images/SPYKART_Car_Rearview_Mirror_Phone_Holder_360_Degree_Extendable_and_Retractable__Universal_360___Car_Rearview_Mirror_Mobile____.jpg	2025-10-31 18:28:51.640288	2025-10-31 18:28:51.640288	\N
180	27	CAROMATIC® Replacement Antenna Rod (Light Quality) for Maruti Suzuki Swift with Two Types of Thread Screws	This is a generic description for CAROMATIC® Replacement Antenna Rod (Light Quality) for Maruti Suzuki Swift with Two Types of Thread Screws.	245	44	public/uploads/images/CAROMATIC___Replacement_Antenna_Rod__Light_Quality__for_Maruti_Suzuki_Swift_with_Two_Types_of_Thread_Screws.jpg	2025-10-31 18:28:51.706149	2025-10-31 18:28:51.706149	\N
181	12	Sparx mens Sd9039g Sneakers	This is a generic description for Sparx mens Sd9039g Sneakers.	499	25	public/uploads/images/Sparx_mens_Sd9039g_Sneakers.jpg	2025-10-31 18:28:51.77631	2025-10-31 18:28:51.77631	\N
182	25	Sparx Mens Sm-439 Sneaker	This is a generic description for Sparx Mens Sm-439 Sneaker.	594	32	public/uploads/images/Sparx_Mens_Sm_439_Sneaker.jpg	2025-10-31 18:28:51.843678	2025-10-31 18:28:51.843678	\N
183	1	crocs Unisex Adult Slate Grey/Lime Punch Bayaband Clog 205089-0GX M8W10	This is a generic description for crocs Unisex Adult Slate Grey/Lime Punch Bayaband Clog 205089-0GX M8W10.	3100	13	public/uploads/images/crocs_Unisex_Adult_Slate_Grey_Lime_Punch_Bayaband_Clog_205089_0GX_M8W10.jpg	2025-10-31 18:28:51.911884	2025-10-31 18:28:51.911884	\N
281	18	LAKMÉ Face It Compact, Marble, 9 g	This is a generic description for LAKMÉ Face It Compact, Marble, 9 g.	153	7	public/uploads/images/LAKM___Face_It_Compact__Marble__9_g.jpg	2025-10-31 18:29:00.857876	2025-10-31 18:29:00.857876	\N
185	12	crocs unisex-adult Bayaband Clog NAVY/PEPPER Clog - 9 UK Men/ 10 UK Women (M10W12) (205089-4CC)	This is a generic description for crocs unisex-adult Bayaband Clog NAVY/PEPPER Clog - 9 UK Men/ 10 UK Women (M10W12) (205089-4CC).	1747	29	public/uploads/images/crocs_unisex_adult_Bayaband_Clog_NAVY_PEPPER_Clog___9_UK_Men__10_UK_Women__M10W12___205089_4CC_.jpg	2025-10-31 18:28:52.032419	2025-10-31 18:28:52.032419	\N
186	2	crocs Bayaband Unisex-Adult SLATEGREY/LIMEPUNCH_N Clog - 9 UK Men/ 10 UK Women (M10W12) (205089-0GX)	This is a generic description for crocs Bayaband Unisex-Adult SLATEGREY/LIMEPUNCH_N Clog - 9 UK Men/ 10 UK Women (M10W12) (205089-0GX).	2271	28	public/uploads/images/crocs_Bayaband_Unisex_Adult_SLATEGREY_LIMEPUNCH_N_Clog___9_UK_Men__10_UK_Women__M10W12___205089_0GX_.jpg	2025-10-31 18:28:52.126889	2025-10-31 18:28:52.126889	\N
187	20	crocs unisex-adult Bayaband Clog SLATE GREY/LIME PUNCH Clog - 6 UK Men/ 7 UK Women (M7W9) (205089-0GX)	This is a generic description for crocs unisex-adult Bayaband Clog SLATE GREY/LIME PUNCH Clog - 6 UK Men/ 7 UK Women (M7W9) (205089-0GX).	1922	7	public/uploads/images/crocs_unisex_adult_Bayaband_Clog_SLATE_GREY_LIME_PUNCH_Clog___6_UK_Men__7_UK_Women__M7W9___205089_0GX_.jpg	2025-10-31 18:28:52.193712	2025-10-31 18:28:52.193712	\N
188	16	crocs unisex-adult Bayaband Clog	This is a generic description for crocs unisex-adult Bayaband Clog.	1747	8	public/uploads/images/crocs_unisex_adult_Bayaband_Clog.jpg	2025-10-31 18:28:52.262051	2025-10-31 18:28:52.262051	\N
189	25	BATA Mens Boss-Slick Formal Shoes, (8516051), Black	This is a generic description for BATA Mens Boss-Slick Formal Shoes, (8516051), Black.	593	37	public/uploads/images/BATA_Mens_Boss_Slick_Formal_Shoes___8516051___Black.jpg	2025-10-31 18:28:52.330713	2025-10-31 18:28:52.330713	\N
190	30	crocs unisex-adult Bayaband Clog Clog	This is a generic description for crocs unisex-adult Bayaband Clog Clog.	1747	33	public/uploads/images/crocs_unisex_adult_Bayaband_Clog_Clog.jpg	2025-10-31 18:28:52.395114	2025-10-31 18:28:52.395114	\N
191	22	Sparx Mens Sd0323g Sneakers	This is a generic description for Sparx Mens Sd0323g Sneakers.	629	14	public/uploads/images/Sparx_Mens_Sd0323g_Sneakers.jpg	2025-10-31 18:28:52.471441	2025-10-31 18:28:52.471441	\N
192	8	Sparx Mens Sd0734g Sneaker	This is a generic description for Sparx Mens Sd0734g Sneaker.	679	27	public/uploads/images/Sparx_Mens_Sd0734g_Sneaker.jpg	2025-10-31 18:28:52.536396	2025-10-31 18:28:52.536396	\N
193	15	crocs unisex-adult Bayaband Clog LEMON/WHITE Clog - 8 UK Men/ 9 UK Women (M9W11) (205089-7B0)	This is a generic description for crocs unisex-adult Bayaband Clog LEMON/WHITE Clog - 8 UK Men/ 9 UK Women (M9W11) (205089-7B0).	2097	7	public/uploads/images/crocs_unisex_adult_Bayaband_Clog_LEMON_WHITE_Clog___8_UK_Men__9_UK_Women__M9W11___205089_7B0_.jpg	2025-10-31 18:28:52.585693	2025-10-31 18:28:52.585693	\N
194	30	crocs Unisex-Adult Literide 360 Clog Tpk Clog	This is a generic description for crocs Unisex-Adult Literide 360 Clog Tpk Clog.	3477	39	public/uploads/images/crocs_Unisex_Adult_Literide_360_Clog_Tpk_Clog.jpg	2025-10-31 18:28:52.682169	2025-10-31 18:28:52.682169	\N
195	2	Hush Puppies Mens Aaron Slip on Sneaker	This is a generic description for Hush Puppies Mens Aaron Slip on Sneaker.	3109	7	public/uploads/images/Hush_Puppies_Mens_Aaron_Slip_on_Sneaker.jpg	2025-10-31 18:28:52.75006	2025-10-31 18:28:52.75006	\N
196	8	crocs unisex-adult Bayaband Clog LEMON/WHITE Clog - 8 UK Men/ 9 UK Women (M9W11) (205089-7B0)	This is a generic description for crocs unisex-adult Bayaband Clog LEMON/WHITE Clog - 8 UK Men/ 9 UK Women (M9W11) (205089-7B0).	1621	27	public/uploads/images/crocs_unisex_adult_Bayaband_Clog_LEMON_WHITE_Clog___8_UK_Men__9_UK_Women__M9W11___205089_7B0_.jpg	2025-10-31 18:28:52.813917	2025-10-31 18:28:52.813917	\N
197	12	Hush Puppies mens Robert Fisherman Fisherman Sandals	This is a generic description for Hush Puppies mens Robert Fisherman Fisherman Sandals.	0	44	public/uploads/images/Hush_Puppies_mens_Robert_Fisherman_Fisherman_Sandals.jpg	2025-10-31 18:28:52.881221	2025-10-31 18:28:52.881221	\N
198	17	crocs mens Bayaband Clog Outdoor Sandals	This is a generic description for crocs mens Bayaband Clog Outdoor Sandals.	1747	43	public/uploads/images/crocs_mens_Bayaband_Clog_Outdoor_Sandals.jpg	2025-10-31 18:28:53.001687	2025-10-31 18:28:53.001687	\N
199	19	US Polo Association Men's Panal Sneakers	This is a generic description for US Polo Association Men's Panal Sneakers.	1799	5	public/uploads/images/US_Polo_Association_Men_s_Panal_Sneakers.jpg	2025-10-31 18:28:54.072478	2025-10-31 18:28:54.072478	\N
200	29	crocs unisex-adult Bayaband Clog LEMON/WHITE Clog - 8 UK Men/ 9 UK Women (M9W11) (205089-7B0)	This is a generic description for crocs unisex-adult Bayaband Clog LEMON/WHITE Clog - 8 UK Men/ 9 UK Women (M9W11) (205089-7B0).	1817	31	public/uploads/images/crocs_unisex_adult_Bayaband_Clog_LEMON_WHITE_Clog___8_UK_Men__9_UK_Women__M9W11___205089_7B0_.jpg	2025-10-31 18:28:54.120043	2025-10-31 18:28:54.120043	\N
201	26	dclub Nipple Covers Reusable Comfortable & Natural Invisible Adhesive Silicone Pasties for Women, Round (Skin)	This is a generic description for dclub Nipple Covers Reusable Comfortable & Natural Invisible Adhesive Silicone Pasties for Women, Round (Skin).	191	28	public/uploads/images/dclub_Nipple_Covers_Reusable_Comfortable___Natural_Invisible_Adhesive_Silicone_Pasties_for_Women__Round__Skin_.jpg	2025-10-31 18:28:54.185831	2025-10-31 18:28:54.185831	\N
202	14	YIFELY double sided tape for clothes tape for clothes Double Sided Tape for Fashion, Clothing and Body (36 Strip Pack) | A...	This is a generic description for YIFELY double sided tape for clothes tape for clothes Double Sided Tape for Fashion, Clothing and Body (36 Strip Pack) | A....	199	39	public/uploads/images/YIFELY_double_sided_tape_for_clothes_tape_for_clothes_Double_Sided_Tape_for_Fashion__Clothing_and_Body__36_Strip_Pack____A___.jpg	2025-10-31 18:28:54.255153	2025-10-31 18:28:54.255153	\N
203	3	Jockey Women's Bikini	This is a generic description for Jockey Women's Bikini.	419	17	public/uploads/images/Jockey_Women_s_Bikini.jpg	2025-10-31 18:28:54.320085	2025-10-31 18:28:54.320085	\N
204	27	Jockey Women Cotton Hipster Brief(Pack of 3)	This is a generic description for Jockey Women Cotton Hipster Brief(Pack of 3).	425	44	public/uploads/images/Jockey_Women_Cotton_Hipster_Brief_Pack_of_3_.jpg	2025-10-31 18:28:54.383274	2025-10-31 18:28:54.383274	\N
205	22	Izaan Mart Women's Retro Driving Rectangular Sunglasses Black Frame, Black Lens (Medium) Set of 1	This is a generic description for Izaan Mart Women's Retro Driving Rectangular Sunglasses Black Frame, Black Lens (Medium) Set of 1.	160	41	public/uploads/images/Izaan_Mart_Women_s_Retro_Driving_Rectangular_Sunglasses_Black_Frame__Black_Lens__Medium__Set_of_1.jpg	2025-10-31 18:28:54.449339	2025-10-31 18:28:54.449339	\N
206	5	GLAMORAS Women Camisole (Glcamisecret_Black-White-Beige_Free Size)	This is a generic description for GLAMORAS Women Camisole (Glcamisecret_Black-White-Beige_Free Size).	284	25	public/uploads/images/GLAMORAS_Women_Camisole__Glcamisecret_Black_White_Beige_Free_Size_.jpg	2025-10-31 18:28:54.513535	2025-10-31 18:28:54.513535	\N
207	2	Pasties for Women 4 Pairs Nipple Covers Reusable Adhesive Silicone Covers	This is a generic description for Pasties for Women 4 Pairs Nipple Covers Reusable Adhesive Silicone Covers.	365	39	public/uploads/images/Pasties_for_Women_4_Pairs_Nipple_Covers_Reusable_Adhesive_Silicone_Covers.jpg	2025-10-31 18:28:54.578106	2025-10-31 18:28:54.578106	\N
323	28	BATA womens Ortho Comfit Ladies Flip-Flops	This is a generic description for BATA womens Ortho Comfit Ladies Flip-Flops.	176	35	public/uploads/images/BATA_womens_Ortho_Comfit_Ladies_Flip_Flops.jpg	2025-10-31 18:29:06.076586	2025-10-31 18:29:06.076586	\N
208	25	Sichumaria Buckle Free Elastic Belt for Women Jeans/Dresses,Sichumaria Ladies Belt for Jeans,Adjustable Belt for Women Jea...	This is a generic description for Sichumaria Buckle Free Elastic Belt for Women Jeans/Dresses,Sichumaria Ladies Belt for Jeans,Adjustable Belt for Women Jea....	299	11	public/uploads/images/Sichumaria_Buckle_Free_Elastic_Belt_for_Women_Jeans_Dresses_Sichumaria_Ladies_Belt_for_Jeans_Adjustable_Belt_for_Women_Jea___.jpg	2025-10-31 18:28:54.842625	2025-10-31 18:28:54.842625	\N
209	8	Sanfe Flix Breast Roll -Breast Shaper & Lifter, Breathable Breast Support Boobtape, 5-meter Breast Lift Tape for Backless,...	This is a generic description for Sanfe Flix Breast Roll -Breast Shaper & Lifter, Breathable Breast Support Boobtape, 5-meter Breast Lift Tape for Backless,....	508	16	public/uploads/images/Sanfe_Flix_Breast_Roll__Breast_Shaper___Lifter__Breathable_Breast_Support_Boobtape__5_meter_Breast_Lift_Tape_for_Backless____.jpg	2025-10-31 18:28:54.906551	2025-10-31 18:28:54.906551	\N
210	12	LEOTUDE Women's Cottonblend Half Sleeve Oversized T-Shirts (Color: Orange)	This is a generic description for LEOTUDE Women's Cottonblend Half Sleeve Oversized T-Shirts (Color: Orange).	309	30	public/uploads/images/LEOTUDE_Women_s_Cottonblend_Half_Sleeve_Oversized_T_Shirts__Color__Orange_.jpg	2025-10-31 18:28:54.970621	2025-10-31 18:28:54.970621	\N
211	5	SHOPPY VILLA WITH SV LOGO Women Camisole (Comi-Secret_Multicolour_Free Size)	This is a generic description for SHOPPY VILLA WITH SV LOGO Women Camisole (Comi-Secret_Multicolour_Free Size).	279	6	public/uploads/images/SHOPPY_VILLA_WITH_SV_LOGO_Women_Camisole__Comi_Secret_Multicolour_Free_Size_.jpg	2025-10-31 18:28:55.037733	2025-10-31 18:28:55.037733	\N
212	28	Rushwak Boob Tape with 10 Nipple Pasties & 36 Fashion Tape Multipurpose Body Tape for Women Push Up & Lifting Breast Tape ...	This is a generic description for Rushwak Boob Tape with 10 Nipple Pasties & 36 Fashion Tape Multipurpose Body Tape for Women Push Up & Lifting Breast Tape ....	499	38	public/uploads/images/Rushwak_Boob_Tape_with_10_Nipple_Pasties___36_Fashion_Tape_Multipurpose_Body_Tape_for_Women_Push_Up___Lifting_Breast_Tape____.jpg	2025-10-31 18:28:55.101913	2025-10-31 18:28:55.101913	\N
213	5	ANNI DESIGNER Women's Cotton Blend Printed Straight Kurta with Pant (Pustak Blue)	This is a generic description for ANNI DESIGNER Women's Cotton Blend Printed Straight Kurta with Pant (Pustak Blue).	435	14	public/uploads/images/ANNI_DESIGNER_Women_s_Cotton_Blend_Printed_Straight_Kurta_with_Pant__Pustak_Blue_.jpg	2025-10-31 18:28:55.166429	2025-10-31 18:28:55.166429	\N
214	11	Sanfe Flix Cotton Nipple Covers, 10 Breathable Nipple Pasties, No Show Bra for Women, Skin Friendly, Disposable (Cotton Ni...	This is a generic description for Sanfe Flix Cotton Nipple Covers, 10 Breathable Nipple Pasties, No Show Bra for Women, Skin Friendly, Disposable (Cotton Ni....	203	45	public/uploads/images/Sanfe_Flix_Cotton_Nipple_Covers__10_Breathable_Nipple_Pasties__No_Show_Bra_for_Women__Skin_Friendly__Disposable__Cotton_Ni___.jpg	2025-10-31 18:28:55.22928	2025-10-31 18:28:55.22928	\N
215	11	Gopalvilla Women's Spandex & Nylon Waist Shapwear(SFH007_FIT to : 30 to 36)	This is a generic description for Gopalvilla Women's Spandex & Nylon Waist Shapwear(SFH007_FIT to : 30 to 36).	259	47	public/uploads/images/Gopalvilla_Women_s_Spandex___Nylon_Waist_Shapwear_SFH007_FIT_to___30_to_36_.jpg	2025-10-31 18:28:55.293602	2025-10-31 18:28:55.293602	\N
216	10	FIMS - Fashion is my style Bra Hook Extender-2 Hook - 3 Eye (with Extra Elastic) Save Your Bra Increase Band Length-Bra Ex...	This is a generic description for FIMS - Fashion is my style Bra Hook Extender-2 Hook - 3 Eye (with Extra Elastic) Save Your Bra Increase Band Length-Bra Ex....	124	36	public/uploads/images/FIMS___Fashion_is_my_style_Bra_Hook_Extender_2_Hook___3_Eye__with_Extra_Elastic__Save_Your_Bra_Increase_Band_Length_Bra_Ex___.jpg	2025-10-31 18:28:55.358757	2025-10-31 18:28:55.358757	\N
217	21	Van Heusen Women Antibacterial Cotton Hipster Panty - Pack of 3	This is a generic description for Van Heusen Women Antibacterial Cotton Hipster Panty - Pack of 3.	419	14	public/uploads/images/Van_Heusen_Women_Antibacterial_Cotton_Hipster_Panty___Pack_of_3.jpg	2025-10-31 18:28:55.424255	2025-10-31 18:28:55.424255	\N
218	27	Vaamsi Women's Cotton Blend Printed Kurta Set with Dupatta (VKSKD1238_Blue)	This is a generic description for Vaamsi Women's Cotton Blend Printed Kurta Set with Dupatta (VKSKD1238_Blue).	679	13	public/uploads/images/Vaamsi_Women_s_Cotton_Blend_Printed_Kurta_Set_with_Dupatta__VKSKD1238_Blue_.jpg	2025-10-31 18:28:55.488076	2025-10-31 18:28:55.488076	\N
219	17	FIMALIA Women's Cotton Clip-on Mock Lace Camisole Cami Secret (Free Size) - Set of 3	This is a generic description for FIMALIA Women's Cotton Clip-on Mock Lace Camisole Cami Secret (Free Size) - Set of 3.	279	16	public/uploads/images/FIMALIA_Women_s_Cotton_Clip_on_Mock_Lace_Camisole_Cami_Secret__Free_Size____Set_of_3.jpg	2025-10-31 18:28:55.550703	2025-10-31 18:28:55.550703	\N
220	11	SIRIL Women's Printed Poly Silk Saree with Blouse	This is a generic description for SIRIL Women's Printed Poly Silk Saree with Blouse.	269	18	public/uploads/images/SIRIL_Women_s_Printed_Poly_Silk_Saree_with_Blouse.jpg	2025-10-31 18:28:55.620311	2025-10-31 18:28:55.620311	\N
221	22	QUXIS Portable High Pressure Foot Air Pump Heavy Compressor Cylinder with Pressure Gauge Floor Pump for Motorbike, for Car...	This is a generic description for QUXIS Portable High Pressure Foot Air Pump Heavy Compressor Cylinder with Pressure Gauge Floor Pump for Motorbike, for Car....	499	12	public/uploads/images/QUXIS_Portable_High_Pressure_Foot_Air_Pump_Heavy_Compressor_Cylinder_with_Pressure_Gauge_Floor_Pump_for_Motorbike__for_Car___.jpg	2025-10-31 18:28:55.684436	2025-10-31 18:28:55.684436	\N
222	5	Boldfit Gym Shaker for Protein Shake Leakproof Shaker Bottles for Protein, Preworkout and Bcaa Shake, Protein Shaker Bottl...	This is a generic description for Boldfit Gym Shaker for Protein Shake Leakproof Shaker Bottles for Protein, Preworkout and Bcaa Shake, Protein Shaker Bottl....	0	13	public/uploads/images/Boldfit_Gym_Shaker_for_Protein_Shake_Leakproof_Shaker_Bottles_for_Protein__Preworkout_and_Bcaa_Shake__Protein_Shaker_Bottl___.jpg	2025-10-31 18:28:55.748072	2025-10-31 18:28:55.748072	\N
223	11	Techista 2-in-1 Rechargeable - Cycle Light (3 Modes) Cycle Light and Horn/Cycle Lights Rechargeable Waterproof (140 dB) Cy...	This is a generic description for Techista 2-in-1 Rechargeable - Cycle Light (3 Modes) Cycle Light and Horn/Cycle Lights Rechargeable Waterproof (140 dB) Cy....	339	44	public/uploads/images/Techista_2_in_1_Rechargeable___Cycle_Light__3_Modes__Cycle_Light_and_Horn_Cycle_Lights_Rechargeable_Waterproof__140_dB__Cy___.jpg	2025-10-31 18:28:55.839023	2025-10-31 18:28:55.839023	\N
224	7	Nivia Plain Encounter Stockings (L, Black) - Polyester Blend, Unisex,Knee Length, Pack of 1 Pair	This is a generic description for Nivia Plain Encounter Stockings (L, Black) - Polyester Blend, Unisex,Knee Length, Pack of 1 Pair.	145	16	public/uploads/images/Nivia_Plain_Encounter_Stockings__L__Black____Polyester_Blend__Unisex_Knee_Length__Pack_of_1_Pair.jpg	2025-10-31 18:28:55.90177	2025-10-31 18:28:55.90177	\N
225	12	Eazo Steel Multipurpose Air Pump with needle (use for Car,Bicycles,Scooters,Balls,Bikes etc)	This is a generic description for Eazo Steel Multipurpose Air Pump with needle (use for Car,Bicycles,Scooters,Balls,Bikes etc).	369	9	public/uploads/images/Eazo_Steel_Multipurpose_Air_Pump_with_needle__use_for_Car_Bicycles_Scooters_Balls_Bikes_etc_.jpg	2025-10-31 18:28:55.963809	2025-10-31 18:28:55.963809	\N
226	9	Gadget Deals Combo of Rechargeable Head Cycle Light and Cycle Tail Light Cycle Light led for Bicycle	This is a generic description for Gadget Deals Combo of Rechargeable Head Cycle Light and Cycle Tail Light Cycle Light led for Bicycle.	279	25	public/uploads/images/Gadget_Deals_Combo_of_Rechargeable_Head_Cycle_Light_and_Cycle_Tail_Light_Cycle_Light_led_for_Bicycle.jpg	2025-10-31 18:28:56.025123	2025-10-31 18:28:56.025123	\N
227	14	Lista Rechargeable Bike Horn and Light 140 DB with Super Bright 250 Lumen Light 3 Modes, Plastic	This is a generic description for Lista Rechargeable Bike Horn and Light 140 DB with Super Bright 250 Lumen Light 3 Modes, Plastic.	339	29	public/uploads/images/Lista_Rechargeable_Bike_Horn_and_Light_140_DB_with_Super_Bright_250_Lumen_Light_3_Modes__Plastic.jpg	2025-10-31 18:28:56.087166	2025-10-31 18:28:56.087166	\N
228	30	PURSUE FASHION Premium Cotton Ankle Socks for Men and Women - Free Size, Solid Unisex Ankle Length Socks, Pack of 5 (Multi...	This is a generic description for PURSUE FASHION Premium Cotton Ankle Socks for Men and Women - Free Size, Solid Unisex Ankle Length Socks, Pack of 5 (Multi....	289	27	public/uploads/images/PURSUE_FASHION_Premium_Cotton_Ankle_Socks_for_Men_and_Women___Free_Size__Solid_Unisex_Ankle_Length_Socks__Pack_of_5__Multi___.jpg	2025-10-31 18:28:56.149993	2025-10-31 18:28:56.149993	\N
229	9	Strauss Bicycle Computer Odometer Speedometer Wired Cyclocomputer, ()	This is a generic description for Strauss Bicycle Computer Odometer Speedometer Wired Cyclocomputer, ().	287	24	public/uploads/images/Strauss_Bicycle_Computer_Odometer_Speedometer_Wired_Cyclocomputer____.jpg	2025-10-31 18:28:56.215301	2025-10-31 18:28:56.215301	\N
230	7	Lista Lista002 Bicycle Silicone Saddle Seat and Cycling Cushion Pad Bike Gel Cover	This is a generic description for Lista Lista002 Bicycle Silicone Saddle Seat and Cycling Cushion Pad Bike Gel Cover.	205	42	public/uploads/images/Lista_Lista002_Bicycle_Silicone_Saddle_Seat_and_Cycling_Cushion_Pad_Bike_Gel_Cover.jpg	2025-10-31 18:28:56.30961	2025-10-31 18:28:56.30961	\N
231	13	Strauss Bicycle Flash Tail Light with Laser, (Black)	This is a generic description for Strauss Bicycle Flash Tail Light with Laser, (Black).	179	39	public/uploads/images/Strauss_Bicycle_Flash_Tail_Light_with_Laser___Black_.jpg	2025-10-31 18:28:56.374624	2025-10-31 18:28:56.374624	\N
232	2	Boldfit Gym Headband for Men and Women - Sports Headband for Workout & Running, Breathable, Non-Slip & Quick Drying Head B...	This is a generic description for Boldfit Gym Headband for Men and Women - Sports Headband for Workout & Running, Breathable, Non-Slip & Quick Drying Head B....	149	5	public/uploads/images/Boldfit_Gym_Headband_for_Men_and_Women___Sports_Headband_for_Workout___Running__Breathable__Non_Slip___Quick_Drying_Head_B___.jpg	2025-10-31 18:28:56.436119	2025-10-31 18:28:56.436119	\N
233	28	DOVEAZ® Sports Water Bottle for Gym, Protein Shaker Bottle, Gallon Water Bottle (1.5 LTR) with Mixer Ball and Strainer (BP...	This is a generic description for DOVEAZ® Sports Water Bottle for Gym, Protein Shaker Bottle, Gallon Water Bottle (1.5 LTR) with Mixer Ball and Strainer (BP....	229	29	public/uploads/images/DOVEAZ___Sports_Water_Bottle_for_Gym__Protein_Shaker_Bottle__Gallon_Water_Bottle__1_5_LTR__with_Mixer_Ball_and_Strainer__BP___.jpg	2025-10-31 18:28:56.504918	2025-10-31 18:28:56.504918	\N
234	17	Leader Scout MTB 26T Mountain Bicycle/Bike Without Gear Single Speed for Men - Sea Green, Ideal for 10 + Years, Frame Siz...	This is a generic description for Leader Scout MTB 26T Mountain Bicycle/Bike Without Gear Single Speed for Men - Sea Green, Ideal for 10 + Years, Frame Siz....	4499	8	public/uploads/images/Leader_Scout_MTB_26T_Mountain_Bicycle_Bike_Without_Gear_Single_Speed_for_Men___Sea_Green__Ideal_for_10___Years__Frame_Siz___.jpg	2025-10-31 18:28:56.569619	2025-10-31 18:28:56.569619	\N
235	16	AmazonBasics ABS Horn Bell for Bicycles	This is a generic description for AmazonBasics ABS Horn Bell for Bicycles.	75	24	public/uploads/images/AmazonBasics_ABS_Horn_Bell_for_Bicycles.jpg	2025-10-31 18:28:56.636025	2025-10-31 18:28:56.636025	\N
236	9	Luusa TFT-1 Tricycle Plug N Play Kids / Baby Tricycle with Parental Control, Cushion seat and Safety Guard Rail for Boys /...	This is a generic description for Luusa TFT-1 Tricycle Plug N Play Kids / Baby Tricycle with Parental Control, Cushion seat and Safety Guard Rail for Boys /....	2649	10	public/uploads/images/Luusa_TFT_1_Tricycle_Plug_N_Play_Kids___Baby_Tricycle_with_Parental_Control__Cushion_seat_and_Safety_Guard_Rail_for_Boys_____.jpg	2025-10-31 18:28:56.905688	2025-10-31 18:28:56.905688	\N
237	16	Luusa TFT RX-500 Plug N Play Kids/Baby Tricycle With Parental Control, Cushion Seat And Seat Belt For 12 Months To 48 Mont...	This is a generic description for Luusa TFT RX-500 Plug N Play Kids/Baby Tricycle With Parental Control, Cushion Seat And Seat Belt For 12 Months To 48 Mont....	2349	14	public/uploads/images/Luusa_TFT_RX_500_Plug_N_Play_Kids_Baby_Tricycle_With_Parental_Control__Cushion_Seat_And_Seat_Belt_For_12_Months_To_48_Mont___.jpg	2025-10-31 18:28:56.968051	2025-10-31 18:28:56.968051	\N
238	6	SignoraWare Charger Stainless Steel Protein Shaker Bottle for Pre-Post Workout | Water Bottle | Leakproof with Knob (750ml...	This is a generic description for SignoraWare Charger Stainless Steel Protein Shaker Bottle for Pre-Post Workout | Water Bottle | Leakproof with Knob (750ml....	544	40	public/uploads/images/SignoraWare_Charger_Stainless_Steel_Protein_Shaker_Bottle_for_Pre_Post_Workout___Water_Bottle___Leakproof_with_Knob__750ml___.jpg	2025-10-31 18:28:57.078703	2025-10-31 18:28:57.078703	\N
239	5	Strauss Bicycle Bottle Holder (Black)	This is a generic description for Strauss Bicycle Bottle Holder (Black).	199	13	public/uploads/images/Strauss_Bicycle_Bottle_Holder__Black_.jpg	2025-10-31 18:28:57.142056	2025-10-31 18:28:57.142056	\N
240	1	Gadget Deals 2-in-1 Rechargeable Cycle Light and Horn with Cycle Tail Light LED Cycle Light for Bicycle Front Rear Light C...	This is a generic description for Gadget Deals 2-in-1 Rechargeable Cycle Light and Horn with Cycle Tail Light LED Cycle Light for Bicycle Front Rear Light C....	399	34	public/uploads/images/Gadget_Deals_2_in_1_Rechargeable_Cycle_Light_and_Horn_with_Cycle_Tail_Light_LED_Cycle_Light_for_Bicycle_Front_Rear_Light_C___.jpg	2025-10-31 18:28:57.412924	2025-10-31 18:28:57.412924	\N
241	19	MuscleBlaze Beginner's Whey Protein (Chocolate, 1 kg / 2.2 lb) No Added Sugar, Faster Muscle Recovery & Improved Strength	This is a generic description for MuscleBlaze Beginner's Whey Protein (Chocolate, 1 kg / 2.2 lb) No Added Sugar, Faster Muscle Recovery & Improved Strength.	1349	24	public/uploads/images/MuscleBlaze_Beginner_s_Whey_Protein__Chocolate__1_kg___2_2_lb__No_Added_Sugar__Faster_Muscle_Recovery___Improved_Strength.jpg	2025-10-31 18:28:57.483768	2025-10-31 18:28:57.483768	\N
242	15	Endura Mass Weight Gainer - 500 g (Chocolate)	This is a generic description for Endura Mass Weight Gainer - 500 g (Chocolate).	563	30	public/uploads/images/Endura_Mass_Weight_Gainer___500_g__Chocolate_.jpg	2025-10-31 18:28:57.551654	2025-10-31 18:28:57.551654	\N
243	26	Neuherbs Skin Collagen, 210g | Collagen Supplement for Women and Men with Biotin, Vitamin C, E, Antioxidant blend ,For Glo...	This is a generic description for Neuherbs Skin Collagen, 210g | Collagen Supplement for Women and Men with Biotin, Vitamin C, E, Antioxidant blend ,For Glo....	749	38	public/uploads/images/Neuherbs_Skin_Collagen__210g___Collagen_Supplement_for_Women_and_Men_with_Biotin__Vitamin_C__E__Antioxidant_blend__For_Glo___.jpg	2025-10-31 18:28:57.617723	2025-10-31 18:28:57.617723	\N
244	14	Carbamide Forte Melatonin Gummies 10mg for Better Sleep | Sleep Supplement - 60 Veg Gummies	This is a generic description for Carbamide Forte Melatonin Gummies 10mg for Better Sleep | Sleep Supplement - 60 Veg Gummies.	499	39	public/uploads/images/Carbamide_Forte_Melatonin_Gummies_10mg_for_Better_Sleep___Sleep_Supplement___60_Veg_Gummies.jpg	2025-10-31 18:28:57.723936	2025-10-31 18:28:57.723936	\N
245	18	Carbamide Forte Multivitamin (100 Veg Tablets) for Women with 43 Ingredients	This is a generic description for Carbamide Forte Multivitamin (100 Veg Tablets) for Women with 43 Ingredients.	499	11	public/uploads/images/Carbamide_Forte_Multivitamin__100_Veg_Tablets__for_Women_with_43_Ingredients.jpg	2025-10-31 18:28:57.795886	2025-10-31 18:28:57.795886	\N
246	10	Follihair New Nutraceutical Pack of 30N Tablets Bottle	This is a generic description for Follihair New Nutraceutical Pack of 30N Tablets Bottle.	567	38	public/uploads/images/Follihair_New_Nutraceutical_Pack_of_30N_Tablets_Bottle.jpg	2025-10-31 18:28:57.8671	2025-10-31 18:28:57.8671	\N
247	21	Fast&Up Creatine Monohydrate (Pack of 250 gms Powder, 83 Servings, Unflavored), Helps Sustain Longer Workout, Muscle Repai...	This is a generic description for Fast&Up Creatine Monohydrate (Pack of 250 gms Powder, 83 Servings, Unflavored), Helps Sustain Longer Workout, Muscle Repai....	1075	30	public/uploads/images/Fast_Up_Creatine_Monohydrate__Pack_of_250_gms_Powder__83_Servings__Unflavored___Helps_Sustain_Longer_Workout__Muscle_Repai___.jpg	2025-10-31 18:28:57.937337	2025-10-31 18:28:57.937337	\N
248	22	UPAKARMA Ayurveda Pure and Natural Shilajit/Shilajeet Resin 15g - Pack of 1	This is a generic description for UPAKARMA Ayurveda Pure and Natural Shilajit/Shilajeet Resin 15g - Pack of 1.	899	28	public/uploads/images/UPAKARMA_Ayurveda_Pure_and_Natural_Shilajit_Shilajeet_Resin_15g___Pack_of_1.jpg	2025-10-31 18:28:58.008311	2025-10-31 18:28:58.008311	\N
249	11	Kapiva Dia Free Juice -(2L) | For Holistic Diabetes Care | Amla, Karela, Jamun, Guduchi & 7 More - Super Saver Pack of 2	This is a generic description for Kapiva Dia Free Juice -(2L) | For Holistic Diabetes Care | Amla, Karela, Jamun, Guduchi & 7 More - Super Saver Pack of 2.	988	38	public/uploads/images/Kapiva_Dia_Free_Juice___2L____For_Holistic_Diabetes_Care___Amla__Karela__Jamun__Guduchi___7_More___Super_Saver_Pack_of_2.jpg	2025-10-31 18:28:58.079467	2025-10-31 18:28:58.079467	\N
250	22	Baidyanath Vansaar Triphala Juice, 1l | Helps Weight Management | Constipation Relief | 100% Herbal Juice made with organi...	This is a generic description for Baidyanath Vansaar Triphala Juice, 1l | Helps Weight Management | Constipation Relief | 100% Herbal Juice made with organi....	233	36	public/uploads/images/Baidyanath_Vansaar_Triphala_Juice__1l___Helps_Weight_Management___Constipation_Relief___100__Herbal_Juice_made_with_organi___.jpg	2025-10-31 18:28:58.148189	2025-10-31 18:28:58.148189	\N
251	23	HERBALIFE Weight Loss Combo (Formula 1 Kulfi Flavor, shake mate, protein powder & Afresh Energy Drink Lemon Flavor (1250 GM)	This is a generic description for HERBALIFE Weight Loss Combo (Formula 1 Kulfi Flavor, shake mate, protein powder & Afresh Energy Drink Lemon Flavor (1250 GM).	3039	22	public/uploads/images/HERBALIFE_Weight_Loss_Combo__Formula_1_Kulfi_Flavor__shake_mate__protein_powder___Afresh_Energy_Drink_Lemon_Flavor__1250_GM_.jpg	2025-10-31 18:28:58.218413	2025-10-31 18:28:58.218413	\N
252	19	Cadbury Bournvita Chocolate Health Drink 1.5KG container (2 x 750g)	This is a generic description for Cadbury Bournvita Chocolate Health Drink 1.5KG container (2 x 750g).	590	10	public/uploads/images/Cadbury_Bournvita_Chocolate_Health_Drink_1_5KG_container__2_x_750g_.jpg	2025-10-31 18:28:58.287261	2025-10-31 18:28:58.287261	\N
253	12	Trivang by Vedrisi Pure Original Himalayan Shilajit/Shilajeet Resin 100% Natural Resin 20G Pack	This is a generic description for Trivang by Vedrisi Pure Original Himalayan Shilajit/Shilajeet Resin 100% Natural Resin 20G Pack.	399	37	public/uploads/images/Trivang_by_Vedrisi_Pure_Original_Himalayan_Shilajit_Shilajeet_Resin_100__Natural_Resin_20G_Pack.jpg	2025-10-31 18:28:58.355768	2025-10-31 18:28:58.355768	\N
254	3	Pediasure Complete Balanced Nutritional Supplement to Help Kids Grow - Pack of 2 kg powder (Vanilla) - Box, Blue	This is a generic description for Pediasure Complete Balanced Nutritional Supplement to Help Kids Grow - Pack of 2 kg powder (Vanilla) - Box, Blue.	0	40	public/uploads/images/Pediasure_Complete_Balanced_Nutritional_Supplement_to_Help_Kids_Grow___Pack_of_2_kg_powder__Vanilla____Box__Blue.jpg	2025-10-31 18:28:58.42567	2025-10-31 18:28:58.42567	\N
255	20	herbalife F 1 Mango F 3 Protein Powder And Afresh Lemon	This is a generic description for herbalife F 1 Mango F 3 Protein Powder And Afresh Lemon.	2475	44	public/uploads/images/herbalife_F_1_Mango_F_3_Protein_Powder_And_Afresh_Lemon.jpg	2025-10-31 18:28:58.493655	2025-10-31 18:28:58.493655	\N
256	13	Pediasure Complete Balanced Nutritional Supplement to Help Kids Grow - Pack of 2 kg Powder(Chocolate) Box, Purple	This is a generic description for Pediasure Complete Balanced Nutritional Supplement to Help Kids Grow - Pack of 2 kg Powder(Chocolate) Box, Purple.	2700	19	public/uploads/images/Pediasure_Complete_Balanced_Nutritional_Supplement_to_Help_Kids_Grow___Pack_of_2_kg_Powder_Chocolate__Box__Purple.jpg	2025-10-31 18:28:58.564732	2025-10-31 18:28:58.564732	\N
257	15	MuscleBlaze Omega 3 Fish Oil Gold 1250mg, 60 Omega 3 Fish Oil Capsules, Triple Strength Formula (560mg EPA & 400mg DHA)	This is a generic description for MuscleBlaze Omega 3 Fish Oil Gold 1250mg, 60 Omega 3 Fish Oil Capsules, Triple Strength Formula (560mg EPA & 400mg DHA).	849	29	public/uploads/images/MuscleBlaze_Omega_3_Fish_Oil_Gold_1250mg__60_Omega_3_Fish_Oil_Capsules__Triple_Strength_Formula__560mg_EPA___400mg_DHA_.jpg	2025-10-31 18:28:58.637143	2025-10-31 18:28:58.637143	\N
258	21	Pediasure Zero Sucrose Complete Balanced Nutrition to Help Kids Grow - 400 gm Vanilla, Purple, (Pediasure Zero Sugar)	This is a generic description for Pediasure Zero Sucrose Complete Balanced Nutrition to Help Kids Grow - 400 gm Vanilla, Purple, (Pediasure Zero Sugar).	565	35	public/uploads/images/Pediasure_Zero_Sucrose_Complete_Balanced_Nutrition_to_Help_Kids_Grow___400_gm_Vanilla__Purple___Pediasure_Zero_Sugar_.jpg	2025-10-31 18:28:58.712544	2025-10-31 18:28:58.712544	\N
259	14	Himalayan Organics Plant Based Vitamin B-12 | Natural Wheat Grass, Moringa, Alfalfa | Boost Energy Level | Good For Nervou...	This is a generic description for Himalayan Organics Plant Based Vitamin B-12 | Natural Wheat Grass, Moringa, Alfalfa | Boost Energy Level | Good For Nervou....	549	49	public/uploads/images/Himalayan_Organics_Plant_Based_Vitamin_B_12___Natural_Wheat_Grass__Moringa__Alfalfa___Boost_Energy_Level___Good_For_Nervou___.jpg	2025-10-31 18:28:58.781814	2025-10-31 18:28:58.781814	\N
260	7	NAKPRO Perform Whey Protein Concentrate | 23g Protein, 5.05g BCAA per Serving | Muscle Recovery Workout Drink, Lean Muscle...	This is a generic description for NAKPRO Perform Whey Protein Concentrate | 23g Protein, 5.05g BCAA per Serving | Muscle Recovery Workout Drink, Lean Muscle....	1377	30	public/uploads/images/NAKPRO_Perform_Whey_Protein_Concentrate___23g_Protein__5_05g_BCAA_per_Serving___Muscle_Recovery_Workout_Drink__Lean_Muscle___.jpg	2025-10-31 18:28:58.853382	2025-10-31 18:28:58.853382	\N
280	3	Pedigree Dry Dog Food for Puppy, Meat & Milk Flavour, 20kg Pack	This is a generic description for Pedigree Dry Dog Food for Puppy, Meat & Milk Flavour, 20kg Pack.	3612	36	public/uploads/images/Pedigree_Dry_Dog_Food_for_Puppy__Meat___Milk_Flavour__20kg_Pack.jpg	2025-10-31 18:29:00.749106	2025-10-31 18:29:00.749106	\N
261	19	Dog Shampoo & Puppy Shampoo - Naturally Organic Dog Shampoo for Smelly Dogs Grooming Products for Dogs, Deshedding Shampoo...	This is a generic description for Dog Shampoo & Puppy Shampoo - Naturally Organic Dog Shampoo for Smelly Dogs Grooming Products for Dogs, Deshedding Shampoo....	189	39	public/uploads/images/Dog_Shampoo___Puppy_Shampoo___Naturally_Organic_Dog_Shampoo_for_Smelly_Dogs_Grooming_Products_for_Dogs__Deshedding_Shampoo___.jpg	2025-10-31 18:28:58.927866	2025-10-31 18:28:58.927866	\N
262	17	QIQI® Dog Bath Brush Body Scrubber Shampoo Dispenser Tick Remover for Shower Bathing and Shedding Soft Silicone Bristles B...	This is a generic description for QIQI® Dog Bath Brush Body Scrubber Shampoo Dispenser Tick Remover for Shower Bathing and Shedding Soft Silicone Bristles B....	199	13	public/uploads/images/QIQI___Dog_Bath_Brush_Body_Scrubber_Shampoo_Dispenser_Tick_Remover_for_Shower_Bathing_and_Shedding_Soft_Silicone_Bristles_B___.jpg	2025-10-31 18:28:58.998813	2025-10-31 18:28:58.998813	\N
263	9	Foodie Puppies Anti-Bacterial Pet Wet Wipes for Dogs, Puppies, & Pets with Fresh Apple Scent 6"x 8" - Pack of 100 Wipes |(...	This is a generic description for Foodie Puppies Anti-Bacterial Pet Wet Wipes for Dogs, Puppies, & Pets with Fresh Apple Scent 6"x 8" - Pack of 100 Wipes |(....	399	15	public/uploads/images/Foodie_Puppies_Anti_Bacterial_Pet_Wet_Wipes_for_Dogs__Puppies____Pets_with_Fresh_Apple_Scent_6_x_8____Pack_of_100_Wipes______.jpg	2025-10-31 18:28:59.067598	2025-10-31 18:28:59.067598	\N
264	29	MS Pet House Rawhide Dog Chew Bone For Young Dogs, Beef Flavor (3 Inches Pack of 36 Bones)	This is a generic description for MS Pet House Rawhide Dog Chew Bone For Young Dogs, Beef Flavor (3 Inches Pack of 36 Bones).	464	34	public/uploads/images/MS_Pet_House_Rawhide_Dog_Chew_Bone_For_Young_Dogs__Beef_Flavor__3_Inches_Pack_of_36_Bones_.jpg	2025-10-31 18:28:59.135347	2025-10-31 18:28:59.135347	\N
265	1	Pedigree PRO Adult Dry Dog Food for Large Breed Active Dog, 3kg Pack	This is a generic description for Pedigree PRO Adult Dry Dog Food for Large Breed Active Dog, 3kg Pack.	1044	41	public/uploads/images/Pedigree_PRO_Adult_Dry_Dog_Food_for_Large_Breed_Active_Dog__3kg_Pack.jpg	2025-10-31 18:28:59.242178	2025-10-31 18:28:59.242178	\N
266	16	Royal Canin Labrador Pellet Adult Dog Food, Meat Flavor, 3 Kg	This is a generic description for Royal Canin Labrador Pellet Adult Dog Food, Meat Flavor, 3 Kg.	2340	7	public/uploads/images/Royal_Canin_Labrador_Pellet_Adult_Dog_Food__Meat_Flavor__3_Kg.jpg	2025-10-31 18:28:59.338334	2025-10-31 18:28:59.338334	\N
267	10	PETLICIOUS & MORE Adult Natural Twisted Rawhide Chew Sticks For Dog, Beef (1000 Gm)	This is a generic description for PETLICIOUS & MORE Adult Natural Twisted Rawhide Chew Sticks For Dog, Beef (1000 Gm).	499	43	public/uploads/images/PETLICIOUS___MORE_Adult_Natural_Twisted_Rawhide_Chew_Sticks_For_Dog__Beef__1000_Gm_.jpg	2025-10-31 18:28:59.438559	2025-10-31 18:28:59.438559	\N
268	14	Peggy 11 Adjustable Pet Feeder Raised Dog Food Bowl, Water Bowls, Dog Feeding Station H-Base Double Bowl Stand Two Stainle...	This is a generic description for Peggy 11 Adjustable Pet Feeder Raised Dog Food Bowl, Water Bowls, Dog Feeding Station H-Base Double Bowl Stand Two Stainle....	629	13	public/uploads/images/Peggy_11_Adjustable_Pet_Feeder_Raised_Dog_Food_Bowl__Water_Bowls__Dog_Feeding_Station_H_Base_Double_Bowl_Stand_Two_Stainle___.jpg	2025-10-31 18:28:59.575813	2025-10-31 18:28:59.575813	\N
269	27	Medfly Healthcare Defender Plus Dewormer for Dogs Of All Life Stages (10 Tablets)	This is a generic description for Medfly Healthcare Defender Plus Dewormer for Dogs Of All Life Stages (10 Tablets).	345	10	public/uploads/images/Medfly_Healthcare_Defender_Plus_Dewormer_for_Dogs_Of_All_Life_Stages__10_Tablets_.jpg	2025-10-31 18:28:59.670665	2025-10-31 18:28:59.670665	\N
270	24	AmazonBasics Two Door Top Load Pet Kennel (23-inch)	This is a generic description for AmazonBasics Two Door Top Load Pet Kennel (23-inch).	1599	28	public/uploads/images/AmazonBasics_Two_Door_Top_Load_Pet_Kennel__23_inch_.jpg	2025-10-31 18:28:59.77293	2025-10-31 18:28:59.77293	\N
271	19	Drools Absolute Calcium Tablet- Dog Supplement, 50 Pieces	This is a generic description for Drools Absolute Calcium Tablet- Dog Supplement, 50 Pieces.	237	37	public/uploads/images/Drools_Absolute_Calcium_Tablet__Dog_Supplement__50_Pieces.jpg	2025-10-31 18:28:59.867131	2025-10-31 18:28:59.867131	\N
272	6	24x7 eMall Dog K9 Police Dog Harness Vest with Hook and Loop Straps and Handle and Adjustable (XL- 28-38 Inch Girth, Black)	This is a generic description for 24x7 eMall Dog K9 Police Dog Harness Vest with Hook and Loop Straps and Handle and Adjustable (XL- 28-38 Inch Girth, Black).	425	17	public/uploads/images/24x7_eMall_Dog_K9_Police_Dog_Harness_Vest_with_Hook_and_Loop_Straps_and_Handle_and_Adjustable__XL__28_38_Inch_Girth__Black_.jpg	2025-10-31 18:28:59.96938	2025-10-31 18:28:59.96938	\N
273	5	Petology Professional Automatic Rechargeable Pet Hair Trimmer with Extra Battery for Dogs, Multicolor	This is a generic description for Petology Professional Automatic Rechargeable Pet Hair Trimmer with Extra Battery for Dogs, Multicolor.	1999	20	public/uploads/images/Petology_Professional_Automatic_Rechargeable_Pet_Hair_Trimmer_with_Extra_Battery_for_Dogs__Multicolor.jpg	2025-10-31 18:29:00.064831	2025-10-31 18:29:00.064831	\N
274	5	Drools Focus Puppy Super Premium Dry Dog Food, Chicken Flavor, 4kg	This is a generic description for Drools Focus Puppy Super Premium Dry Dog Food, Chicken Flavor, 4kg.	1691	27	public/uploads/images/Drools_Focus_Puppy_Super_Premium_Dry_Dog_Food__Chicken_Flavor__4kg.jpg	2025-10-31 18:29:00.16783	2025-10-31 18:29:00.16783	\N
275	5	Foodie Puppies Natural Latex Rubber Squeaky Ball Dog Toy - (Claw Ball) Small to Medium Dogs & Puppy | Durable, Cute Puppy ...	This is a generic description for Foodie Puppies Natural Latex Rubber Squeaky Ball Dog Toy - (Claw Ball) Small to Medium Dogs & Puppy | Durable, Cute Puppy ....	140	49	public/uploads/images/Foodie_Puppies_Natural_Latex_Rubber_Squeaky_Ball_Dog_Toy____Claw_Ball__Small_to_Medium_Dogs___Puppy___Durable__Cute_Puppy____.jpg	2025-10-31 18:29:00.259085	2025-10-31 18:29:00.259085	\N
276	6	AmazonBasics Pet Training Pads with Leak-Proof Quick-Dry Design, for Small Dogs and Puppies, Regular, 100 Count	This is a generic description for AmazonBasics Pet Training Pads with Leak-Proof Quick-Dry Design, for Small Dogs and Puppies, Regular, 100 Count.	1339	15	public/uploads/images/AmazonBasics_Pet_Training_Pads_with_Leak_Proof_Quick_Dry_Design__for_Small_Dogs_and_Puppies__Regular__100_Count.jpg	2025-10-31 18:29:00.351597	2025-10-31 18:29:00.351597	\N
277	4	Meat Up 100% Veg Dry Adult Dog Food, Vegetable Flavor, 3kg (Buy 1 Get 1 Free)	This is a generic description for Meat Up 100% Veg Dry Adult Dog Food, Vegetable Flavor, 3kg (Buy 1 Get 1 Free).	0	19	public/uploads/images/Meat_Up_100__Veg_Dry_Adult_Dog_Food__Vegetable_Flavor__3kg__Buy_1_Get_1_Free_.jpg	2025-10-31 18:29:00.454176	2025-10-31 18:29:00.454176	\N
278	5	Purepet Chicken & Veg Puppy Dry Dog Food , 10kg	This is a generic description for Purepet Chicken & Veg Puppy Dry Dog Food , 10kg.	1079	40	public/uploads/images/Purepet_Chicken___Veg_Puppy_Dry_Dog_Food___10kg.jpg	2025-10-31 18:29:00.545884	2025-10-31 18:29:00.545884	\N
279	30	Neville Pet Hair Remover - Best dog accessories for puppy - dog hair remover - Lint Remover Roller for dog Fur - Dog & Cat...	This is a generic description for Neville Pet Hair Remover - Best dog accessories for puppy - dog hair remover - Lint Remover Roller for dog Fur - Dog & Cat....	499	23	public/uploads/images/Neville_Pet_Hair_Remover___Best_dog_accessories_for_puppy___dog_hair_remover___Lint_Remover_Roller_for_dog_Fur___Dog___Cat___.jpg	2025-10-31 18:29:00.649764	2025-10-31 18:29:00.649764	\N
282	27	Colorbar cosmetics Intensely Rich Kajal-Creatively, Black, 0.30 g	This is a generic description for Colorbar cosmetics Intensely Rich Kajal-Creatively, Black, 0.30 g.	110	7	public/uploads/images/Colorbar_cosmetics_Intensely_Rich_Kajal_Creatively__Black__0_30_g.jpg	2025-10-31 18:29:00.959509	2025-10-31 18:29:00.959509	\N
283	23	Swiss Beauty Bold Matte Lipliner Pencil Set | Long Stay | Smudge Free | Waterproof | Creamy Lip Liner Pencil| Multi Color,...	This is a generic description for Swiss Beauty Bold Matte Lipliner Pencil Set | Long Stay | Smudge Free | Waterproof | Creamy Lip Liner Pencil| Multi Color,....	497	9	public/uploads/images/Swiss_Beauty_Bold_Matte_Lipliner_Pencil_Set___Long_Stay___Smudge_Free___Waterproof___Creamy_Lip_Liner_Pencil__Multi_Color____.jpg	2025-10-31 18:29:01.065952	2025-10-31 18:29:01.065952	\N
284	8	Lakme Eyebrow Pencil, Black, 2 g	This is a generic description for Lakme Eyebrow Pencil, Black, 2 g.	68	13	public/uploads/images/Lakme_Eyebrow_Pencil__Black__2_g.jpg	2025-10-31 18:29:01.169543	2025-10-31 18:29:01.169543	\N
285	12	Just Herbs Ayurvedic Liquid Lipstick Kit Set of 5 with Long Lasting, Hydrating & Lightweight Lip Colour, Nudes & Browns - ...	This is a generic description for Just Herbs Ayurvedic Liquid Lipstick Kit Set of 5 with Long Lasting, Hydrating & Lightweight Lip Colour, Nudes & Browns - ....	521	25	public/uploads/images/Just_Herbs_Ayurvedic_Liquid_Lipstick_Kit_Set_of_5_with_Long_Lasting__Hydrating___Lightweight_Lip_Colour__Nudes___Browns______.jpg	2025-10-31 18:29:01.26089	2025-10-31 18:29:01.26089	\N
286	8	Maybelline New York Eyeliner Glossy Finish, Intense Colour, Long-lasting, 36Hr wear, Lasting Drama Gel Eyeliner,2.5g Black	This is a generic description for Maybelline New York Eyeliner Glossy Finish, Intense Colour, Long-lasting, 36Hr wear, Lasting Drama Gel Eyeliner,2.5g Black.	405	39	public/uploads/images/Maybelline_New_York_Eyeliner_Glossy_Finish__Intense_Colour__Long_lasting__36Hr_wear__Lasting_Drama_Gel_Eyeliner_2_5g_Black.jpg	2025-10-31 18:29:01.363873	2025-10-31 18:29:01.363873	\N
287	15	Lakmé 9 To 5 Flawless Matte Complexion Compact Powder, Melon, Absorbs Oil, Conceals & Gives Radiant Skin - All Day Matte F...	This is a generic description for Lakmé 9 To 5 Flawless Matte Complexion Compact Powder, Melon, Absorbs Oil, Conceals & Gives Radiant Skin - All Day Matte F....	490	32	public/uploads/images/Lakm___9_To_5_Flawless_Matte_Complexion_Compact_Powder__Melon__Absorbs_Oil__Conceals___Gives_Radiant_Skin___All_Day_Matte_F___.jpg	2025-10-31 18:29:01.460985	2025-10-31 18:29:01.460985	\N
288	27	Jaquline USA Onestroke Super Black Kajal Twin Pack, Smudge Proof, Water Proof, Black, Matte Finish (Pack Of 2)	This is a generic description for Jaquline USA Onestroke Super Black Kajal Twin Pack, Smudge Proof, Water Proof, Black, Matte Finish (Pack Of 2).	121	23	public/uploads/images/Jaquline_USA_Onestroke_Super_Black_Kajal_Twin_Pack__Smudge_Proof__Water_Proof__Black__Matte_Finish__Pack_Of_2_.jpg	2025-10-31 18:29:01.562508	2025-10-31 18:29:01.562508	\N
289	9	The Derma Co 2% Niacinamide Hydrating BB Cream with SPF 30 PA++ Enriched with 1% Hyaluronic Acid Complex & Aquaxyl™ - 30 g	This is a generic description for The Derma Co 2% Niacinamide Hydrating BB Cream with SPF 30 PA++ Enriched with 1% Hyaluronic Acid Complex & Aquaxyl™ - 30 g.	362	8	public/uploads/images/The_Derma_Co_2__Niacinamide_Hydrating_BB_Cream_with_SPF_30_PA___Enriched_with_1__Hyaluronic_Acid_Complex___Aquaxyl______30_g.jpg	2025-10-31 18:29:01.659682	2025-10-31 18:29:01.659682	\N
290	23	LAKMÉ Eyeconic Kajal, 0.35g, Deep Black New Matte Finish	This is a generic description for LAKMÉ Eyeconic Kajal, 0.35g, Deep Black New Matte Finish.	159	15	public/uploads/images/LAKM___Eyeconic_Kajal__0_35g__Deep_Black_New_Matte_Finish.jpg	2025-10-31 18:29:01.761885	2025-10-31 18:29:01.761885	\N
291	26	Wet n Wild Lipstick, Mocha (Matte)	This is a generic description for Wet n Wild Lipstick, Mocha (Matte).	325	41	public/uploads/images/Wet_n_Wild_Lipstick__Mocha__Matte_.jpg	2025-10-31 18:29:01.852315	2025-10-31 18:29:01.852315	\N
292	2	MyGlamm Super Serum BB Cream - 201 Pine - 15gm | BB Cream with SPF 50 & Hyaluronic Acid | 24 Hr Long Lasting & Hydrating	This is a generic description for MyGlamm Super Serum BB Cream - 201 Pine - 15gm | BB Cream with SPF 50 & Hyaluronic Acid | 24 Hr Long Lasting & Hydrating.	174	30	public/uploads/images/MyGlamm_Super_Serum_BB_Cream___201_Pine___15gm___BB_Cream_with_SPF_50___Hyaluronic_Acid___24_Hr_Long_Lasting___Hydrating.jpg	2025-10-31 18:29:01.944338	2025-10-31 18:29:01.944338	\N
293	29	Pond's Natural Glow Face Powder, Pink Glow - 30G	This is a generic description for Pond's Natural Glow Face Powder, Pink Glow - 30G.	0	27	public/uploads/images/Pond_s_Natural_Glow_Face_Powder__Pink_Glow___30G.jpg	2025-10-31 18:29:02.033776	2025-10-31 18:29:02.033776	\N
294	25	MINISO Synthetic Bristle Makeup Brush Set- Pink, 7 Piece	This is a generic description for MINISO Synthetic Bristle Makeup Brush Set- Pink, 7 Piece.	0	24	public/uploads/images/MINISO_Synthetic_Bristle_Makeup_Brush_Set__Pink__7_Piece.jpg	2025-10-31 18:29:02.126736	2025-10-31 18:29:02.126736	\N
295	1	URBANMAC Blush Brush for Makeup, Foundation Brush for Face Blush Liquid Powder Foundation Blusher Brush for Blending Liqui...	This is a generic description for URBANMAC Blush Brush for Makeup, Foundation Brush for Face Blush Liquid Powder Foundation Blusher Brush for Blending Liqui....	329	36	public/uploads/images/URBANMAC_Blush_Brush_for_Makeup__Foundation_Brush_for_Face_Blush_Liquid_Powder_Foundation_Blusher_Brush_for_Blending_Liqui___.jpg	2025-10-31 18:29:02.239432	2025-10-31 18:29:02.239432	\N
296	30	MyGlamm POPxo Makeup Collection No Drama, Mini Lip Kit Lipstick, Nude Lipstick, Crème Finish, Paraben Free, Long Lasting F...	This is a generic description for MyGlamm POPxo Makeup Collection No Drama, Mini Lip Kit Lipstick, Nude Lipstick, Crème Finish, Paraben Free, Long Lasting F....	175	41	public/uploads/images/MyGlamm_POPxo_Makeup_Collection_No_Drama__Mini_Lip_Kit_Lipstick__Nude_Lipstick__Cr__me_Finish__Paraben_Free__Long_Lasting_F___.jpg	2025-10-31 18:29:02.339933	2025-10-31 18:29:02.339933	\N
297	14	Love Earth Lip Tint & Cheek Tint Multipot-Be The Change With Richness Of Jojoba Oil And Vitamin E For Lips, Eyelids & Chee...	This is a generic description for Love Earth Lip Tint & Cheek Tint Multipot-Be The Change With Richness Of Jojoba Oil And Vitamin E For Lips, Eyelids & Chee....	245	5	public/uploads/images/Love_Earth_Lip_Tint___Cheek_Tint_Multipot_Be_The_Change_With_Richness_Of_Jojoba_Oil_And_Vitamin_E_For_Lips__Eyelids___Chee___.jpg	2025-10-31 18:29:02.443511	2025-10-31 18:29:02.443511	\N
298	30	Lakme Insta Eye Liner, Black Semi_Matte Finish, Water Resistant, Long-Lasting, 9 Ml	This is a generic description for Lakme Insta Eye Liner, Black Semi_Matte Finish, Water Resistant, Long-Lasting, 9 Ml.	110	39	public/uploads/images/Lakme_Insta_Eye_Liner__Black_Semi_Matte_Finish__Water_Resistant__Long_Lasting__9_Ml.jpg	2025-10-31 18:29:02.577817	2025-10-31 18:29:02.577817	\N
299	2	Swiss Beauty Real MakeUp Base Hightlighting Primer| Skin-hydrating Poreless Primer with Natural Glow finish for Face makeu...	This is a generic description for Swiss Beauty Real MakeUp Base Hightlighting Primer| Skin-hydrating Poreless Primer with Natural Glow finish for Face makeu....	264	26	public/uploads/images/Swiss_Beauty_Real_MakeUp_Base_Hightlighting_Primer__Skin_hydrating_Poreless_Primer_with_Natural_Glow_finish_for_Face_makeu___.jpg	2025-10-31 18:29:03.678623	2025-10-31 18:29:03.678623	\N
324	28	Campus Women's Alexa Running Shoes	This is a generic description for Campus Women's Alexa Running Shoes.	883	47	public/uploads/images/Campus_Women_s_Alexa_Running_Shoes.jpg	2025-10-31 18:29:06.181009	2025-10-31 18:29:06.181009	\N
300	17	Plum Naturstudio All-Day-Wear Kohl Kajal, Matte Finish Black Brilliance With Free Sharpener, Smudge-Proof, Waterproof, 2-I...	This is a generic description for Plum Naturstudio All-Day-Wear Kohl Kajal, Matte Finish Black Brilliance With Free Sharpener, Smudge-Proof, Waterproof, 2-I....	337	45	public/uploads/images/Plum_Naturstudio_All_Day_Wear_Kohl_Kajal__Matte_Finish_Black_Brilliance_With_Free_Sharpener__Smudge_Proof__Waterproof__2_I___.jpg	2025-10-31 18:29:03.779242	2025-10-31 18:29:03.779242	\N
301	21	LookMark Men's Poly Cotton Digital Printed Stitched Half Sleeve Shirt	This is a generic description for LookMark Men's Poly Cotton Digital Printed Stitched Half Sleeve Shirt.	359	40	public/uploads/images/LookMark_Men_s_Poly_Cotton_Digital_Printed_Stitched_Half_Sleeve_Shirt.jpg	2025-10-31 18:29:03.875258	2025-10-31 18:29:03.875258	\N
302	16	Lyriq Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt	This is a generic description for Lyriq Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt.	398	44	public/uploads/images/Lyriq_Casual_Shirt_for_Men___Shirt_for_Men___Men_Stylish_Shirt____Men_Printed_Shirt.jpg	2025-10-31 18:29:03.976464	2025-10-31 18:29:03.976464	\N
303	22	Allen Solly Men's Slim Fit Shirt	This is a generic description for Allen Solly Men's Slim Fit Shirt.	759	48	public/uploads/images/Allen_Solly_Men_s_Slim_Fit_Shirt.jpg	2025-10-31 18:29:04.072556	2025-10-31 18:29:04.072556	\N
304	5	Dennis Lingo Men's Solid Slim Fit Cotton Casual Shirt with Spread Collar & Full Sleeves	This is a generic description for Dennis Lingo Men's Solid Slim Fit Cotton Casual Shirt with Spread Collar & Full Sleeves.	575	34	public/uploads/images/Dennis_Lingo_Men_s_Solid_Slim_Fit_Cotton_Casual_Shirt_with_Spread_Collar___Full_Sleeves.jpg	2025-10-31 18:29:04.178054	2025-10-31 18:29:04.178054	\N
305	17	Lymio Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt (Shed Floral)	This is a generic description for Lymio Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt (Shed Floral).	349	41	public/uploads/images/Lymio_Casual_Shirt_for_Men___Shirt_for_Men___Men_Stylish_Shirt____Men_Printed_Shirt__Shed_Floral_.jpg	2025-10-31 18:29:04.280744	2025-10-31 18:29:04.280744	\N
306	17	Lymio Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt (Patta)	This is a generic description for Lymio Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt (Patta).	349	5	public/uploads/images/Lymio_Casual_Shirt_for_Men___Shirt_for_Men___Men_Stylish_Shirt____Men_Printed_Shirt__Patta_.jpg	2025-10-31 18:29:04.373965	2025-10-31 18:29:04.373965	\N
307	26	Dennis Lingo Men's Solid Slim Fit Casual Shirt	This is a generic description for Dennis Lingo Men's Solid Slim Fit Casual Shirt.	575	8	public/uploads/images/Dennis_Lingo_Men_s_Solid_Slim_Fit_Casual_Shirt.jpg	2025-10-31 18:29:04.462908	2025-10-31 18:29:04.462908	\N
308	2	Dennis Lingo Men's Checkered Slim Fit Cotton Casual Shirt	This is a generic description for Dennis Lingo Men's Checkered Slim Fit Cotton Casual Shirt.	610	35	public/uploads/images/Dennis_Lingo_Men_s_Checkered_Slim_Fit_Cotton_Casual_Shirt.jpg	2025-10-31 18:29:04.556958	2025-10-31 18:29:04.556958	\N
309	9	Lymio Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt (Karrey)	This is a generic description for Lymio Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt (Karrey).	349	7	public/uploads/images/Lymio_Casual_Shirt_for_Men___Shirt_for_Men___Men_Stylish_Shirt____Men_Printed_Shirt__Karrey_.jpg	2025-10-31 18:29:04.660914	2025-10-31 18:29:04.660914	\N
310	20	Lymio Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt (Mistry)	This is a generic description for Lymio Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt (Mistry).	349	8	public/uploads/images/Lymio_Casual_Shirt_for_Men___Shirt_for_Men___Men_Stylish_Shirt____Men_Printed_Shirt__Mistry_.jpg	2025-10-31 18:29:04.756112	2025-10-31 18:29:04.756112	\N
311	3	GUSTAVE Men's Shirt Stays Adjustable Elastic Shirt Garters with Locking Non-Slip Clips	This is a generic description for GUSTAVE Men's Shirt Stays Adjustable Elastic Shirt Garters with Locking Non-Slip Clips.	637	9	public/uploads/images/GUSTAVE_Men_s_Shirt_Stays_Adjustable_Elastic_Shirt_Garters_with_Locking_Non_Slip_Clips.jpg	2025-10-31 18:29:04.862358	2025-10-31 18:29:04.862358	\N
312	23	Amazon Brand - Inkast Denim Co. Men Casual Shirt	This is a generic description for Amazon Brand - Inkast Denim Co. Men Casual Shirt.	690	22	public/uploads/images/Amazon_Brand___Inkast_Denim_Co__Men_Casual_Shirt.jpg	2025-10-31 18:29:04.970151	2025-10-31 18:29:04.970151	\N
313	4	Lyriq Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt	This is a generic description for Lyriq Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt.	398	45	public/uploads/images/Lyriq_Casual_Shirt_for_Men___Shirt_for_Men___Men_Stylish_Shirt____Men_Printed_Shirt.jpg	2025-10-31 18:29:05.077669	2025-10-31 18:29:05.077669	\N
314	6	Dennis Lingo Men's Cotton Buffalo Check Slim Fit Casual Shirt with Pocket, Full Sleeve Shirt for Formal & Casual Wear	This is a generic description for Dennis Lingo Men's Cotton Buffalo Check Slim Fit Casual Shirt with Pocket, Full Sleeve Shirt for Formal & Casual Wear.	625	6	public/uploads/images/Dennis_Lingo_Men_s_Cotton_Buffalo_Check_Slim_Fit_Casual_Shirt_with_Pocket__Full_Sleeve_Shirt_for_Formal___Casual_Wear.jpg	2025-10-31 18:29:05.180149	2025-10-31 18:29:05.180149	\N
315	7	Diverse Men's Regular Fit Formal Shirt	This is a generic description for Diverse Men's Regular Fit Formal Shirt.	424	45	public/uploads/images/Diverse_Men_s_Regular_Fit_Formal_Shirt.jpg	2025-10-31 18:29:05.273666	2025-10-31 18:29:05.273666	\N
316	1	U-TURN Men's Cotton Solid Formal/Semi Formal Shirt	This is a generic description for U-TURN Men's Cotton Solid Formal/Semi Formal Shirt.	378	22	public/uploads/images/U_TURN_Men_s_Cotton_Solid_Formal_Semi_Formal_Shirt.jpg	2025-10-31 18:29:05.380305	2025-10-31 18:29:05.380305	\N
317	17	Dennis Lingo Men's Shirt	This is a generic description for Dennis Lingo Men's Shirt.	499	28	public/uploads/images/Dennis_Lingo_Men_s_Shirt.jpg	2025-10-31 18:29:05.482876	2025-10-31 18:29:05.482876	\N
318	23	UNIBLISS Men's Casual Shirt Printed Rayon Halfsleeve	This is a generic description for UNIBLISS Men's Casual Shirt Printed Rayon Halfsleeve.	449	49	public/uploads/images/UNIBLISS_Men_s_Casual_Shirt_Printed_Rayon_Halfsleeve.jpg	2025-10-31 18:29:05.576884	2025-10-31 18:29:05.576884	\N
319	30	Miraan Men's Long Sleeve Casual Denim Shirt (SIGDENIM)	This is a generic description for Miraan Men's Long Sleeve Casual Denim Shirt (SIGDENIM).	569	32	public/uploads/images/Miraan_Men_s_Long_Sleeve_Casual_Denim_Shirt__SIGDENIM_.jpg	2025-10-31 18:29:05.684107	2025-10-31 18:29:05.684107	\N
320	12	Dennis Lingo Men Casual Shirts	This is a generic description for Dennis Lingo Men Casual Shirts.	499	48	public/uploads/images/Dennis_Lingo_Men_Casual_Shirts.jpg	2025-10-31 18:29:05.78822	2025-10-31 18:29:05.78822	\N
321	11	BATA Women's Kafi Slipper	This is a generic description for BATA Women's Kafi Slipper.	323	9	public/uploads/images/BATA_Women_s_Kafi_Slipper.jpg	2025-10-31 18:29:05.891618	2025-10-31 18:29:05.891618	\N
322	30	DOCTOR EXTRA SOFT Doctor Ortho Slippers for Women.	This is a generic description for DOCTOR EXTRA SOFT Doctor Ortho Slippers for Women..	399	15	public/uploads/images/DOCTOR_EXTRA_SOFT_Doctor_Ortho_Slippers_for_Women_.jpg	2025-10-31 18:29:05.983734	2025-10-31 18:29:05.983734	\N
325	9	ASIAN Women's Trendy-21 Casual Sneaker Colour Changing Shoes with Extra Cushion Lightwight Lace-Up Shoes for Women's & Girl's	This is a generic description for ASIAN Women's Trendy-21 Casual Sneaker Colour Changing Shoes with Extra Cushion Lightwight Lace-Up Shoes for Women's & Girl's.	699	35	public/uploads/images/ASIAN_Women_s_Trendy_21_Casual_Sneaker_Colour_Changing_Shoes_with_Extra_Cushion_Lightwight_Lace_Up_Shoes_for_Women_s___Girl_s.jpg	2025-10-31 18:29:06.27297	2025-10-31 18:29:06.27297	\N
326	14	BATA womens Ortho Lds Slipper	This is a generic description for BATA womens Ortho Lds Slipper.	323	38	public/uploads/images/BATA_womens_Ortho_Lds_Slipper.jpg	2025-10-31 18:29:06.348228	2025-10-31 18:29:06.348228	\N
327	30	Daily Use Slippers For Women/Bathroom Slippers/Home Slippers/All day wear FL-427	This is a generic description for Daily Use Slippers For Women/Bathroom Slippers/Home Slippers/All day wear FL-427.	325	30	public/uploads/images/Daily_Use_Slippers_For_Women_Bathroom_Slippers_Home_Slippers_All_day_wear_FL_427.jpg	2025-10-31 18:29:06.439358	2025-10-31 18:29:06.439358	\N
328	12	Sichumaria Anti-Wrinkle Shoes Flod Protectors Toe Box Defloder Shoes Flod Guards for Sneaker and Casual Shoes Soft Materia...	This is a generic description for Sichumaria Anti-Wrinkle Shoes Flod Protectors Toe Box Defloder Shoes Flod Guards for Sneaker and Casual Shoes Soft Materia....	238	18	public/uploads/images/Sichumaria_Anti_Wrinkle_Shoes_Flod_Protectors_Toe_Box_Defloder_Shoes_Flod_Guards_for_Sneaker_and_Casual_Shoes_Soft_Materia___.jpg	2025-10-31 18:29:06.530564	2025-10-31 18:29:06.530564	\N
329	30	BATA Women's Vintage Th Flip Flop	This is a generic description for BATA Women's Vintage Th Flip Flop.	294	10	public/uploads/images/BATA_Women_s_Vintage_Th_Flip_Flop.jpg	2025-10-31 18:29:06.618989	2025-10-31 18:29:06.618989	\N
330	14	FLITE Women's Fl0366l Slippers	This is a generic description for FLITE Women's Fl0366l Slippers.	239	27	public/uploads/images/FLITE_Women_s_Fl0366l_Slippers.jpg	2025-10-31 18:29:06.737873	2025-10-31 18:29:06.737873	\N
331	30	Sparx Womens Sx0167l Running Shoes	This is a generic description for Sparx Womens Sx0167l Running Shoes.	940	11	public/uploads/images/Sparx_Womens_Sx0167l_Running_Shoes.jpg	2025-10-31 18:29:06.832143	2025-10-31 18:29:06.832143	\N
332	21	Red Tape Women's Walking Shoes	This is a generic description for Red Tape Women's Walking Shoes.	1215	38	public/uploads/images/Red_Tape_Women_s_Walking_Shoes.jpg	2025-10-31 18:29:06.927564	2025-10-31 18:29:06.927564	\N
333	14	Campus Women's Sd-062 Outdoor Sandals	This is a generic description for Campus Women's Sd-062 Outdoor Sandals.	421	7	public/uploads/images/Campus_Women_s_Sd_062_Outdoor_Sandals.jpg	2025-10-31 18:29:07.062791	2025-10-31 18:29:07.062791	\N
334	8	FLITE womens Fl0291l Flip-Flop	This is a generic description for FLITE womens Fl0291l Flip-Flop.	294	29	public/uploads/images/FLITE_womens_Fl0291l_Flip_Flop.jpg	2025-10-31 18:29:08.169132	2025-10-31 18:29:08.169132	\N
335	23	BATA Womens Felice Espadrilles	This is a generic description for BATA Womens Felice Espadrilles.	485	42	public/uploads/images/BATA_Womens_Felice_Espadrilles.jpg	2025-10-31 18:29:08.272474	2025-10-31 18:29:08.272474	\N
336	1	Duosoft House Slipper for Women's Care Dr Orthopaedic Super Comfort Fitting Flat Cushion Chappal Flip-Flop for Ladies and ...	This is a generic description for Duosoft House Slipper for Women's Care Dr Orthopaedic Super Comfort Fitting Flat Cushion Chappal Flip-Flop for Ladies and ....	265	8	public/uploads/images/Duosoft_House_Slipper_for_Women_s_Care_Dr_Orthopaedic_Super_Comfort_Fitting_Flat_Cushion_Chappal_Flip_Flop_for_Ladies_and____.jpg	2025-10-31 18:29:08.369376	2025-10-31 18:29:08.369376	\N
337	6	Campus Women's Cristy Running Shoes	This is a generic description for Campus Women's Cristy Running Shoes.	579	7	public/uploads/images/Campus_Women_s_Cristy_Running_Shoes.jpg	2025-10-31 18:29:08.471899	2025-10-31 18:29:08.471899	\N
338	10	DOCTOR EXTRA SOFT Flexible Memory Foam Women's Shoes for Walking Gym Training,Casual, Sports,Slip-On,Lightweight Lace up A...	This is a generic description for DOCTOR EXTRA SOFT Flexible Memory Foam Women's Shoes for Walking Gym Training,Casual, Sports,Slip-On,Lightweight Lace up A....	599	37	public/uploads/images/DOCTOR_EXTRA_SOFT_Flexible_Memory_Foam_Women_s_Shoes_for_Walking_Gym_Training_Casual__Sports_Slip_On_Lightweight_Lace_up_A___.jpg	2025-10-31 18:29:08.579256	2025-10-31 18:29:08.579256	\N
339	2	FLITE Women Flip-Flops	This is a generic description for FLITE Women Flip-Flops.	289	27	public/uploads/images/FLITE_Women_Flip_Flops.jpg	2025-10-31 18:29:08.69765	2025-10-31 18:29:08.69765	\N
340	11	TRASE Women's Fashion Sandals | Light weight, Comfortable & Trendy Flatform Sandals for Girls | Soft Footbed | Casual and ...	This is a generic description for TRASE Women's Fashion Sandals | Light weight, Comfortable & Trendy Flatform Sandals for Girls | Soft Footbed | Casual and ....	499	18	public/uploads/images/TRASE_Women_s_Fashion_Sandals___Light_weight__Comfortable___Trendy_Flatform_Sandals_for_Girls___Soft_Footbed___Casual_and____.jpg	2025-10-31 18:29:08.793575	2025-10-31 18:29:08.793575	\N
341	16	Campus Men's Maxico Running Shoes	This is a generic description for Campus Men's Maxico Running Shoes.	675	18	public/uploads/images/Campus_Men_s_Maxico_Running_Shoes.jpg	2025-10-31 18:29:08.901135	2025-10-31 18:29:08.901135	\N
342	14	Sparx Men's Running Shoes	This is a generic description for Sparx Men's Running Shoes.	1274	33	public/uploads/images/Sparx_Men_s_Running_Shoes.jpg	2025-10-31 18:29:09.007088	2025-10-31 18:29:09.007088	\N
343	16	Sparx Mens Sx0500g Running Shoe	This is a generic description for Sparx Mens Sx0500g Running Shoe.	769	26	public/uploads/images/Sparx_Mens_Sx0500g_Running_Shoe.jpg	2025-10-31 18:29:09.100114	2025-10-31 18:29:09.100114	\N
344	14	Van Heusen Athleisure Men Regular Fit Joggers - Cotton Rich - Smart Tech, Easy Stain Release, Anti Stat, Ultra Soft, Quick...	This is a generic description for Van Heusen Athleisure Men Regular Fit Joggers - Cotton Rich - Smart Tech, Easy Stain Release, Anti Stat, Ultra Soft, Quick....	909	46	public/uploads/images/Van_Heusen_Athleisure_Men_Regular_Fit_Joggers___Cotton_Rich___Smart_Tech__Easy_Stain_Release__Anti_Stat__Ultra_Soft__Quick___.jpg	2025-10-31 18:29:09.192546	2025-10-31 18:29:09.192546	\N
345	19	Bourge Men's Loire-z126 Running Shoes	This is a generic description for Bourge Men's Loire-z126 Running Shoes.	493	20	public/uploads/images/Bourge_Men_s_Loire_z126_Running_Shoes.jpg	2025-10-31 18:29:09.301714	2025-10-31 18:29:09.301714	\N
346	30	Giordano Sport Shoes for Men	This is a generic description for Giordano Sport Shoes for Men.	1999	18	public/uploads/images/Giordano_Sport_Shoes_for_Men.jpg	2025-10-31 18:29:09.409372	2025-10-31 18:29:09.409372	\N
347	10	U.S. POLO ASSN. Men's Regular fit T-Shirt	This is a generic description for U.S. POLO ASSN. Men's Regular fit T-Shirt.	499	7	public/uploads/images/U_S__POLO_ASSN__Men_s_Regular_fit_T_Shirt.jpg	2025-10-31 18:29:09.50997	2025-10-31 18:29:09.50997	\N
348	22	Merrell Men's Moab 2 Vent Low Rise Hiking Boots Grey (Castle Rock) 6.5 UK	This is a generic description for Merrell Men's Moab 2 Vent Low Rise Hiking Boots Grey (Castle Rock) 6.5 UK.	0	35	public/uploads/images/Merrell_Men_s_Moab_2_Vent_Low_Rise_Hiking_Boots_Grey__Castle_Rock__6_5_UK.jpg	2025-10-31 18:29:09.60671	2025-10-31 18:29:09.60671	\N
349	10	Bourge Mens Loire-z1 Running Shoes	This is a generic description for Bourge Mens Loire-z1 Running Shoes.	699	10	public/uploads/images/Bourge_Mens_Loire_z1_Running_Shoes.jpg	2025-10-31 18:29:09.711703	2025-10-31 18:29:09.711703	\N
350	22	Bourge Mens Vega-z5 Running Shoes	This is a generic description for Bourge Mens Vega-z5 Running Shoes.	659	7	public/uploads/images/Bourge_Mens_Vega_z5_Running_Shoes.jpg	2025-10-31 18:29:09.80486	2025-10-31 18:29:09.80486	\N
351	22	Nivia HY-Court 2.0 Badminton Shoe for Mens | Rubber Sole Shoes with Upper Mesh for Sports, Badminton, Volleyball, Squash, ...	This is a generic description for Nivia HY-Court 2.0 Badminton Shoe for Mens | Rubber Sole Shoes with Upper Mesh for Sports, Badminton, Volleyball, Squash, ....	1562	41	public/uploads/images/Nivia_HY_Court_2_0_Badminton_Shoe_for_Mens___Rubber_Sole_Shoes_with_Upper_Mesh_for_Sports__Badminton__Volleyball__Squash_____.jpg	2025-10-31 18:29:09.899375	2025-10-31 18:29:09.899375	\N
352	14	Woodland Mens G 40777cma Sneaker	This is a generic description for Woodland Mens G 40777cma Sneaker.	2142	27	public/uploads/images/Woodland_Mens_G_40777cma_Sneaker.jpg	2025-10-31 18:29:10.007101	2025-10-31 18:29:10.007101	\N
353	7	Adidas Mens Throb M Running Shoes	This is a generic description for Adidas Mens Throb M Running Shoes.	1619	17	public/uploads/images/Adidas_Mens_Throb_M_Running_Shoes.jpg	2025-10-31 18:29:10.100193	2025-10-31 18:29:10.100193	\N
354	26	Power Men's Gallop Running Shoes	This is a generic description for Power Men's Gallop Running Shoes.	766	24	public/uploads/images/Power_Men_s_Gallop_Running_Shoes.jpg	2025-10-31 18:29:10.206005	2025-10-31 18:29:10.206005	\N
355	20	Lotto Mens Vertigo Running Shoes	This is a generic description for Lotto Mens Vertigo Running Shoes.	833	48	public/uploads/images/Lotto_Mens_Vertigo_Running_Shoes.jpg	2025-10-31 18:29:10.30151	2025-10-31 18:29:10.30151	\N
356	20	Nike Men's Air Max Infuriate 2 Mid Premium	This is a generic description for Nike Men's Air Max Infuriate 2 Mid Premium.	0	42	public/uploads/images/Nike_Men_s_Air_Max_Infuriate_2_Mid_Premium.jpg	2025-10-31 18:29:10.437678	2025-10-31 18:29:10.437678	\N
357	2	Jockey 2714 Men's Super Combed Cotton Rich Solid Round Neck Half Sleeve T-Shirt	This is a generic description for Jockey 2714 Men's Super Combed Cotton Rich Solid Round Neck Half Sleeve T-Shirt.	549	41	public/uploads/images/Jockey_2714_Men_s_Super_Combed_Cotton_Rich_Solid_Round_Neck_Half_Sleeve_T_Shirt.jpg	2025-10-31 18:29:10.583898	2025-10-31 18:29:10.583898	\N
358	23	Campus Men's Running Shoes	This is a generic description for Campus Men's Running Shoes.	1234	43	public/uploads/images/Campus_Men_s_Running_Shoes.jpg	2025-10-31 18:29:10.718839	2025-10-31 18:29:10.718839	\N
359	15	Nivia Flash Shoe Badminton Shoes for Mens | Rubber Sole with PVC Synthetic Leather Upper and mesh for Sports, Badminton, V...	This is a generic description for Nivia Flash Shoe Badminton Shoes for Mens | Rubber Sole with PVC Synthetic Leather Upper and mesh for Sports, Badminton, V....	0	35	public/uploads/images/Nivia_Flash_Shoe_Badminton_Shoes_for_Mens___Rubber_Sole_with_PVC_Synthetic_Leather_Upper_and_mesh_for_Sports__Badminton__V___.jpg	2025-10-31 18:29:10.821476	2025-10-31 18:29:10.821476	\N
360	27	Jockey Men's Cotton Sport Shorts	This is a generic description for Jockey Men's Cotton Sport Shorts.	778	14	public/uploads/images/Jockey_Men_s_Cotton_Sport_Shorts.jpg	2025-10-31 18:29:10.913308	2025-10-31 18:29:10.913308	\N
361	21	Samsung 80 cm (32 Inches) Wondertainment Series HD Ready LED Smart TV UA32T4340BKXXL (Glossy Black)	This is a generic description for Samsung 80 cm (32 Inches) Wondertainment Series HD Ready LED Smart TV UA32T4340BKXXL (Glossy Black).	12990	17	public/uploads/images/Samsung_80_cm__32_Inches__Wondertainment_Series_HD_Ready_LED_Smart_TV_UA32T4340BKXXL__Glossy_Black_.jpg	2025-10-31 18:29:11.01842	2025-10-31 18:29:11.01842	\N
362	14	MI 80 cm (32 inches) 5A Series HD Ready Smart Android LED TV L32M7-5AIN (Black)	This is a generic description for MI 80 cm (32 inches) 5A Series HD Ready Smart Android LED TV L32M7-5AIN (Black).	13999	33	public/uploads/images/MI_80_cm__32_inches__5A_Series_HD_Ready_Smart_Android_LED_TV_L32M7_5AIN__Black_.jpg	2025-10-31 18:29:11.112565	2025-10-31 18:29:11.112565	\N
363	21	Redmi 80 cm (32 inches) Android 11 Series HD Ready Smart LED TV | L32M6-RA/L32M7-RA (Black)	This is a generic description for Redmi 80 cm (32 inches) Android 11 Series HD Ready Smart LED TV | L32M6-RA/L32M7-RA (Black).	13999	19	public/uploads/images/Redmi_80_cm__32_inches__Android_11_Series_HD_Ready_Smart_LED_TV___L32M6_RA_L32M7_RA__Black_.jpg	2025-10-31 18:29:11.23569	2025-10-31 18:29:11.23569	\N
364	11	OnePlus 138 cm (55 inches) Y Series 4K Ultra HD Smart Android LED TV 55Y1S Pro (Black)	This is a generic description for OnePlus 138 cm (55 inches) Y Series 4K Ultra HD Smart Android LED TV 55Y1S Pro (Black).	38999	40	public/uploads/images/OnePlus_138_cm__55_inches__Y_Series_4K_Ultra_HD_Smart_Android_LED_TV_55Y1S_Pro__Black_.jpg	2025-10-31 18:29:11.33264	2025-10-31 18:29:11.33264	\N
365	21	OnePlus 80 cm (32 inches) Y Series HD Ready LED Smart Android TV 32Y1 (Black)	This is a generic description for OnePlus 80 cm (32 inches) Y Series HD Ready LED Smart Android TV 32Y1 (Black).	14999	50	public/uploads/images/OnePlus_80_cm__32_inches__Y_Series_HD_Ready_LED_Smart_Android_TV_32Y1__Black_.jpg	2025-10-31 18:29:11.440806	2025-10-31 18:29:11.440806	\N
366	26	Acer 80 cm (32 inches) I Series HD Ready Android Smart LED TV AR32AR2841HDFL (Black)	This is a generic description for Acer 80 cm (32 inches) I Series HD Ready Android Smart LED TV AR32AR2841HDFL (Black).	10999	10	public/uploads/images/Acer_80_cm__32_inches__I_Series_HD_Ready_Android_Smart_LED_TV_AR32AR2841HDFL__Black_.jpg	2025-10-31 18:29:11.533417	2025-10-31 18:29:11.533417	\N
367	9	Redmi 108 cm (43 inches) Android 11 Series Full HD Smart LED TV L43M6-RA/L43M7-RA (Black)	This is a generic description for Redmi 108 cm (43 inches) Android 11 Series Full HD Smart LED TV L43M6-RA/L43M7-RA (Black).	21999	18	public/uploads/images/Redmi_108_cm__43_inches__Android_11_Series_Full_HD_Smart_LED_TV_L43M6_RA_L43M7_RA__Black_.jpg	2025-10-31 18:29:11.623667	2025-10-31 18:29:11.623667	\N
368	12	VW 80 cm (32 inches) Frameless Series HD Ready Android Smart LED TV VW32S (Black)	This is a generic description for VW 80 cm (32 inches) Frameless Series HD Ready Android Smart LED TV VW32S (Black).	7999	33	public/uploads/images/VW_80_cm__32_inches__Frameless_Series_HD_Ready_Android_Smart_LED_TV_VW32S__Black_.jpg	2025-10-31 18:29:11.726654	2025-10-31 18:29:11.726654	\N
369	7	Samsung 108 cm (43 inches) Crystal 4K Neo Series Ultra HD Smart LED TV UA43AUE65AKXXL (Black)	This is a generic description for Samsung 108 cm (43 inches) Crystal 4K Neo Series Ultra HD Smart LED TV UA43AUE65AKXXL (Black).	29990	42	public/uploads/images/Samsung_108_cm__43_inches__Crystal_4K_Neo_Series_Ultra_HD_Smart_LED_TV_UA43AUE65AKXXL__Black_.jpg	2025-10-31 18:29:11.837162	2025-10-31 18:29:11.837162	\N
370	15	Samsung 108 cm (43 inches) Crystal 4K Series Ultra HD Smart LED TV UA43AUE60AKLXL (Black)	This is a generic description for Samsung 108 cm (43 inches) Crystal 4K Series Ultra HD Smart LED TV UA43AUE60AKLXL (Black).	28990	8	public/uploads/images/Samsung_108_cm__43_inches__Crystal_4K_Series_Ultra_HD_Smart_LED_TV_UA43AUE60AKLXL__Black_.jpg	2025-10-31 18:29:11.943452	2025-10-31 18:29:11.943452	\N
371	30	LG 80 cm (32 inches) HD Ready Smart LED TV 32LM563BPTC (Dark Iron Gray)	This is a generic description for LG 80 cm (32 inches) HD Ready Smart LED TV 32LM563BPTC (Dark Iron Gray).	13990	14	public/uploads/images/LG_80_cm__32_inches__HD_Ready_Smart_LED_TV_32LM563BPTC__Dark_Iron_Gray_.jpg	2025-10-31 18:29:12.046962	2025-10-31 18:29:12.046962	\N
372	19	OnePlus 126 cm (50 inches) Y Series 4K Ultra HD Smart Android LED TV 50Y1S Pro (Black)	This is a generic description for OnePlus 126 cm (50 inches) Y Series 4K Ultra HD Smart Android LED TV 50Y1S Pro (Black).	32999	25	public/uploads/images/OnePlus_126_cm__50_inches__Y_Series_4K_Ultra_HD_Smart_Android_LED_TV_50Y1S_Pro__Black_.jpg	2025-10-31 18:29:12.141286	2025-10-31 18:29:12.141286	\N
373	18	Acer 139 cm (55 inches) I Series 4K Ultra HD Android Smart LED TV AR55AR2851UDFL (Black)	This is a generic description for Acer 139 cm (55 inches) I Series 4K Ultra HD Android Smart LED TV AR55AR2851UDFL (Black).	29999	42	public/uploads/images/Acer_139_cm__55_inches__I_Series_4K_Ultra_HD_Android_Smart_LED_TV_AR55AR2851UDFL__Black_.jpg	2025-10-31 18:29:12.23632	2025-10-31 18:29:12.23632	\N
374	6	VW 80 cm (32 inches) Frameless Series HD Ready LED TV VW32A (Black)	This is a generic description for VW 80 cm (32 inches) Frameless Series HD Ready LED TV VW32A (Black).	6999	50	public/uploads/images/VW_80_cm__32_inches__Frameless_Series_HD_Ready_LED_TV_VW32A__Black_.jpg	2025-10-31 18:29:12.554665	2025-10-31 18:29:12.554665	\N
375	25	OnePlus 108 cm (43 inches) Y Series 4K Ultra HD Smart Android LED TV 43Y1S Pro (Black)	This is a generic description for OnePlus 108 cm (43 inches) Y Series 4K Ultra HD Smart Android LED TV 43Y1S Pro (Black).	29999	39	public/uploads/images/OnePlus_108_cm__43_inches__Y_Series_4K_Ultra_HD_Smart_Android_LED_TV_43Y1S_Pro__Black_.jpg	2025-10-31 18:29:12.65349	2025-10-31 18:29:12.65349	\N
376	22	Hisense 139 cm (55 inches) Bezelless Series 4K Ultra HD Smart LED Google TV 55A6H (Black)	This is a generic description for Hisense 139 cm (55 inches) Bezelless Series 4K Ultra HD Smart LED Google TV 55A6H (Black).	34999	46	public/uploads/images/Hisense_139_cm__55_inches__Bezelless_Series_4K_Ultra_HD_Smart_LED_Google_TV_55A6H__Black_.jpg	2025-10-31 18:29:12.964613	2025-10-31 18:29:12.964613	\N
377	22	OnePlus 80 cm (32 inches) Y Series HD Ready Smart Android LED TV 32 Y1S (Black)	This is a generic description for OnePlus 80 cm (32 inches) Y Series HD Ready Smart Android LED TV 32 Y1S (Black).	15999	33	public/uploads/images/OnePlus_80_cm__32_inches__Y_Series_HD_Ready_Smart_Android_LED_TV_32_Y1S__Black_.jpg	2025-10-31 18:29:13.073261	2025-10-31 18:29:13.073261	\N
378	22	TCL 100 cm (40 inches) Full HD Certified Android Smart LED TV 40S6505 (Black)	This is a generic description for TCL 100 cm (40 inches) Full HD Certified Android Smart LED TV 40S6505 (Black).	16990	9	public/uploads/images/TCL_100_cm__40_inches__Full_HD_Certified_Android_Smart_LED_TV_40S6505__Black_.jpg	2025-10-31 18:29:13.176642	2025-10-31 18:29:13.176642	\N
379	21	Redmi 108 cm (43 inches) 4K Ultra HD Android Smart LED TV X43 | L43R7-7AIN (Black)	This is a generic description for Redmi 108 cm (43 inches) 4K Ultra HD Android Smart LED TV X43 | L43R7-7AIN (Black).	26999	48	public/uploads/images/Redmi_108_cm__43_inches__4K_Ultra_HD_Android_Smart_LED_TV_X43___L43R7_7AIN__Black_.jpg	2025-10-31 18:29:13.277612	2025-10-31 18:29:13.277612	\N
380	14	LG 108 cm (43 inches) 4K Ultra HD Smart LED TV 43UQ7500PSF (Ceramic Black)	This is a generic description for LG 108 cm (43 inches) 4K Ultra HD Smart LED TV 43UQ7500PSF (Ceramic Black).	30490	19	public/uploads/images/LG_108_cm__43_inches__4K_Ultra_HD_Smart_LED_TV_43UQ7500PSF__Ceramic_Black_.jpg	2025-10-31 18:29:13.377881	2025-10-31 18:29:13.377881	\N
381	2	DURACELL 36 Watts Fast Wall Charger Adapter, Type C Power Delivery & QC 3.0 USB Charger Fast Charging Compatible with iPho...	This is a generic description for DURACELL 36 Watts Fast Wall Charger Adapter, Type C Power Delivery & QC 3.0 USB Charger Fast Charging Compatible with iPho....	1599	45	public/uploads/images/DURACELL_36_Watts_Fast_Wall_Charger_Adapter__Type_C_Power_Delivery___QC_3_0_USB_Charger_Fast_Charging_Compatible_with_iPho___.jpg	2025-10-31 18:29:13.469561	2025-10-31 18:29:13.469561	\N
382	26	DearJoy Big Fibre Filled Baby Pillow and Stuffed Animal Elephant Soft Toy of Plush Hugging Pillow Material for Kids Boy/Gi...	This is a generic description for DearJoy Big Fibre Filled Baby Pillow and Stuffed Animal Elephant Soft Toy of Plush Hugging Pillow Material for Kids Boy/Gi....	585	43	public/uploads/images/DearJoy_Big_Fibre_Filled_Baby_Pillow_and_Stuffed_Animal_Elephant_Soft_Toy_of_Plush_Hugging_Pillow_Material_for_Kids_Boy_Gi___.jpg	2025-10-31 18:29:13.574474	2025-10-31 18:29:13.574474	\N
383	28	Centy Toys Plastic Pull Back Auto Rickshaw, Number Of Pieces: 1, Multicolour	This is a generic description for Centy Toys Plastic Pull Back Auto Rickshaw, Number Of Pieces: 1, Multicolour.	149	22	public/uploads/images/Centy_Toys_Plastic_Pull_Back_Auto_Rickshaw__Number_Of_Pieces__1__Multicolour.jpg	2025-10-31 18:29:13.696238	2025-10-31 18:29:13.696238	\N
384	16	Skillmatics Board Game - Rapid Rumble, Educational and Clever Category Game, Games for Kids, Teens & Adults	This is a generic description for Skillmatics Board Game - Rapid Rumble, Educational and Clever Category Game, Games for Kids, Teens & Adults.	664	46	public/uploads/images/Skillmatics_Board_Game___Rapid_Rumble__Educational_and_Clever_Category_Game__Games_for_Kids__Teens___Adults.jpg	2025-10-31 18:29:13.796273	2025-10-31 18:29:13.796273	\N
385	10	Harry Potter 1–3 Box Set: A Magical Adventure Begins	This is a generic description for Harry Potter 1–3 Box Set: A Magical Adventure Begins.	649	5	public/uploads/images/Harry_Potter_1___3_Box_Set__A_Magical_Adventure_Begins.jpg	2025-10-31 18:29:13.891834	2025-10-31 18:29:13.891834	\N
386	13	zest 4 toyz Globe for Kids, Stem Steam Educational World Globe with Magnifying Glass for Kids/Political Globe/Office Glob...	This is a generic description for zest 4 toyz Globe for Kids, Stem Steam Educational World Globe with Magnifying Glass for Kids/Political Globe/Office Glob....	539	45	public/uploads/images/zest_4_toyz_Globe_for_Kids__Stem_Steam_Educational_World_Globe_with_Magnifying_Glass_for_Kids_Political_Globe_Office_Glob___.jpg	2025-10-31 18:29:14.000379	2025-10-31 18:29:14.000379	\N
387	3	Aashirvaad Nature's Super Foods Organic Arhar/Tur Dal Pouch, 500 g	This is a generic description for Aashirvaad Nature's Super Foods Organic Arhar/Tur Dal Pouch, 500 g.	75	44	public/uploads/images/Aashirvaad_Nature_s_Super_Foods_Organic_Arhar_Tur_Dal_Pouch__500_g.jpg	2025-10-31 18:29:14.093733	2025-10-31 18:29:14.093733	\N
388	17	Drawing Book A4 Size Approx | Plain Sketch Pad for Kids, Students & Artists | 34 White Blank Unruled Pages | 29.5 x 21 cm...	This is a generic description for Drawing Book A4 Size Approx | Plain Sketch Pad for Kids, Students & Artists | 34 White Blank Unruled Pages | 29.5 x 21 cm....	0	39	public/uploads/images/Drawing_Book_A4_Size_Approx___Plain_Sketch_Pad_for_Kids__Students___Artists___34_White_Blank_Unruled_Pages___29_5_x_21_cm___.jpg	2025-10-31 18:29:14.214969	2025-10-31 18:29:14.214969	\N
389	4	pTron Volta 12W Fast Charging USB Wall Charger with 1m Micro USB Cable, Made in India, BIS Certified Single Port USB Wall ...	This is a generic description for pTron Volta 12W Fast Charging USB Wall Charger with 1m Micro USB Cable, Made in India, BIS Certified Single Port USB Wall ....	199	8	public/uploads/images/pTron_Volta_12W_Fast_Charging_USB_Wall_Charger_with_1m_Micro_USB_Cable__Made_in_India__BIS_Certified_Single_Port_USB_Wall____.jpg	2025-10-31 18:29:14.315419	2025-10-31 18:29:14.315419	\N
390	2	Cubelelo QiYi QiDi S 2x2 Stickerless Speedcube Puzzle for Kids & Adults Magic Speedy Stress Buster Brainstorming Puzzle Cu...	This is a generic description for Cubelelo QiYi QiDi S 2x2 Stickerless Speedcube Puzzle for Kids & Adults Magic Speedy Stress Buster Brainstorming Puzzle Cu....	199	29	public/uploads/images/Cubelelo_QiYi_QiDi_S_2x2_Stickerless_Speedcube_Puzzle_for_Kids___Adults_Magic_Speedy_Stress_Buster_Brainstorming_Puzzle_Cu___.jpg	2025-10-31 18:29:14.460146	2025-10-31 18:29:14.460146	\N
391	15	VGRASSP Handheld Video Game Console, Retro Mini Game with 400 Classic Sup Game TV Compatible for Kids, Rechargeable 8 Bit ...	This is a generic description for VGRASSP Handheld Video Game Console, Retro Mini Game with 400 Classic Sup Game TV Compatible for Kids, Rechargeable 8 Bit ....	649	40	public/uploads/images/VGRASSP_Handheld_Video_Game_Console__Retro_Mini_Game_with_400_Classic_Sup_Game_TV_Compatible_for_Kids__Rechargeable_8_Bit____.jpg	2025-10-31 18:29:14.560439	2025-10-31 18:29:14.560439	\N
392	18	Funskool Fundough - Mini Fun Pack ,Shaping and Sculpting , 3years + ,6 Pieces Multi-Colour	This is a generic description for Funskool Fundough - Mini Fun Pack ,Shaping and Sculpting , 3years + ,6 Pieces Multi-Colour.	0	6	public/uploads/images/Funskool_Fundough___Mini_Fun_Pack__Shaping_and_Sculpting___3years____6_Pieces_Multi_Colour.jpg	2025-10-31 18:29:14.667314	2025-10-31 18:29:14.667314	\N
393	19	Cr18 Collection 2 In 1 Baby Horse Rider And Rocker For Kids Age 1-5 Years (Multicolour)	This is a generic description for Cr18 Collection 2 In 1 Baby Horse Rider And Rocker For Kids Age 1-5 Years (Multicolour).	589	20	public/uploads/images/Cr18_Collection_2_In_1_Baby_Horse_Rider_And_Rocker_For_Kids_Age_1_5_Years__Multicolour_.jpg	2025-10-31 18:29:14.776409	2025-10-31 18:29:14.776409	\N
394	7	Smartivity Telescope STEM DIY Toys for Kids 8 to 14 Years | Measure Hight & Distance | Best Birthday Gifts for Boys & Girl...	This is a generic description for Smartivity Telescope STEM DIY Toys for Kids 8 to 14 Years | Measure Hight & Distance | Best Birthday Gifts for Boys & Girl....	591	33	public/uploads/images/Smartivity_Telescope_STEM_DIY_Toys_for_Kids_8_to_14_Years___Measure_Hight___Distance___Best_Birthday_Gifts_for_Boys___Girl___.jpg	2025-10-31 18:29:14.882269	2025-10-31 18:29:14.882269	\N
395	9	Cubelelo Drift 3x3 (Mirror Silver) Stickerless Magic Speed Cube for Kids & Adults Speedy Stress Buster Brainstorming Puzzle	This is a generic description for Cubelelo Drift 3x3 (Mirror Silver) Stickerless Magic Speed Cube for Kids & Adults Speedy Stress Buster Brainstorming Puzzle.	349	7	public/uploads/images/Cubelelo_Drift_3x3__Mirror_Silver__Stickerless_Magic_Speed_Cube_for_Kids___Adults_Speedy_Stress_Buster_Brainstorming_Puzzle.jpg	2025-10-31 18:29:14.995233	2025-10-31 18:29:14.995233	\N
396	25	Toy Gun with Jump Ejectinging Magazine, Soft Bullets, Pistol Toys forBirthday Boy Foam Blaster Soft Bullet Play Gun with 1...	This is a generic description for Toy Gun with Jump Ejectinging Magazine, Soft Bullets, Pistol Toys forBirthday Boy Foam Blaster Soft Bullet Play Gun with 1....	168	9	public/uploads/images/Toy_Gun_with_Jump_Ejectinging_Magazine__Soft_Bullets__Pistol_Toys_forBirthday_Boy_Foam_Blaster_Soft_Bullet_Play_Gun_with_1___.jpg	2025-10-31 18:29:15.102481	2025-10-31 18:29:15.102481	\N
397	8	SEAHELTON Flash Cards for Kids Talking English Words Flash Cards Preschool Electronic Reading Early Talking Flashcards Toy...	This is a generic description for SEAHELTON Flash Cards for Kids Talking English Words Flash Cards Preschool Electronic Reading Early Talking Flashcards Toy....	479	39	public/uploads/images/SEAHELTON_Flash_Cards_for_Kids_Talking_English_Words_Flash_Cards_Preschool_Electronic_Reading_Early_Talking_Flashcards_Toy___.jpg	2025-10-31 18:29:15.212389	2025-10-31 18:29:15.212389	\N
398	15	Happiesta Toys Talking Cactus Baby Toys for Kids Dancing Cactus Toys Can Sing Wriggle & Singing Recording Repeat What You ...	This is a generic description for Happiesta Toys Talking Cactus Baby Toys for Kids Dancing Cactus Toys Can Sing Wriggle & Singing Recording Repeat What You ....	499	44	public/uploads/images/Happiesta_Toys_Talking_Cactus_Baby_Toys_for_Kids_Dancing_Cactus_Toys_Can_Sing_Wriggle___Singing_Recording_Repeat_What_You____.jpg	2025-10-31 18:29:15.310222	2025-10-31 18:29:15.310222	\N
399	7	Toys Talking Cactus Baby Toys for Kids Dancing Cactus Toys Can Sing Wriggle & Singing Recording Repeat What You Say Funny ...	This is a generic description for Toys Talking Cactus Baby Toys for Kids Dancing Cactus Toys Can Sing Wriggle & Singing Recording Repeat What You Say Funny ....	460	10	public/uploads/images/Toys_Talking_Cactus_Baby_Toys_for_Kids_Dancing_Cactus_Toys_Can_Sing_Wriggle___Singing_Recording_Repeat_What_You_Say_Funny____.jpg	2025-10-31 18:29:16.422333	2025-10-31 18:29:16.422333	\N
400	8	VARIETY CANVAS 50 Sheet A5 Sketchbook Set | Top Spiral-Bound Sketchpad for Artists | Sketching and Drawing Acid Free Pape...	This is a generic description for VARIETY CANVAS 50 Sheet A5 Sketchbook Set | Top Spiral-Bound Sketchpad for Artists | Sketching and Drawing Acid Free Pape....	199	33	public/uploads/images/VARIETY_CANVAS_50_Sheet_A5_Sketchbook_Set___Top_Spiral_Bound_Sketchpad_for_Artists___Sketching_and_Drawing_Acid_Free_Pape___.jpg	2025-10-31 18:29:16.526986	2025-10-31 18:29:16.526986	\N
\.


--
-- Data for Name: stores; Type: TABLE DATA; Schema: public; Owner: nimons_user
--

COPY public.stores (store_id, user_id, store_name, store_description, store_logo_path, balance, created_at, updated_at) FROM stdin;
1	1	Pinnacle Emporium	Welcome to Pinnacle Emporium, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:31.794942	2025-10-31 18:28:31.794942
2	2	Zenith Mart	Welcome to Zenith Mart, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:31.894422	2025-10-31 18:28:31.894422
3	3	Oasis Outlet	Welcome to Oasis Outlet, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:31.991464	2025-10-31 18:28:31.991464
4	4	Quantum Bazaar	Welcome to Quantum Bazaar, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:32.090611	2025-10-31 18:28:32.090611
5	5	Nexus Retail	Welcome to Nexus Retail, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:32.187867	2025-10-31 18:28:32.187867
6	6	Celestial Corner	Welcome to Celestial Corner, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:32.284224	2025-10-31 18:28:32.284224
7	7	Terra Firma Finds	Welcome to Terra Firma Finds, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:32.380687	2025-10-31 18:28:32.380687
8	8	Elysian Emporium	Welcome to Elysian Emporium, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:32.477143	2025-10-31 18:28:32.477143
9	9	Apex Market	Welcome to Apex Market, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:32.573387	2025-10-31 18:28:32.573387
10	10	Radiant Retail	Welcome to Radiant Retail, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:32.670131	2025-10-31 18:28:32.670131
11	11	Sapphire Store	Welcome to Sapphire Store, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:32.767583	2025-10-31 18:28:32.767583
12	12	Golden Goose Goods	Welcome to Golden Goose Goods, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:32.864827	2025-10-31 18:28:32.864827
13	13	Silver Lining Supplies	Welcome to Silver Lining Supplies, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:32.962086	2025-10-31 18:28:32.962086
14	14	Diamond Deals	Welcome to Diamond Deals, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:33.061718	2025-10-31 18:28:33.061718
15	15	Ruby Retail	Welcome to Ruby Retail, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:33.159743	2025-10-31 18:28:33.159743
16	16	Emerald Emporium	Welcome to Emerald Emporium, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:33.255553	2025-10-31 18:28:33.255553
17	17	Garnet Goods	Welcome to Garnet Goods, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:33.353453	2025-10-31 18:28:33.353453
18	18	Topaz Treasures	Welcome to Topaz Treasures, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:33.450231	2025-10-31 18:28:33.450231
19	19	Opal Outlet	Welcome to Opal Outlet, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:33.546085	2025-10-31 18:28:33.546085
20	20	Amethyst Alley	Welcome to Amethyst Alley, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:33.642197	2025-10-31 18:28:33.642197
21	21	The Gadget Grove	Welcome to The Gadget Grove, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:33.738672	2025-10-31 18:28:33.738672
22	22	The Fashion Frontier	Welcome to The Fashion Frontier, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:33.835074	2025-10-31 18:28:33.835074
23	23	The Book Nook	Welcome to The Book Nook, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:34.917603	2025-10-31 18:28:34.917603
24	24	The Sports Spot	Welcome to The Sports Spot, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:35.013644	2025-10-31 18:28:35.013644
25	25	The Pet Pad	Welcome to The Pet Pad, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:35.109957	2025-10-31 18:28:35.109957
26	26	The Health Hub	Welcome to The Health Hub, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:35.205771	2025-10-31 18:28:35.205771
27	27	The Beauty Boutique	Welcome to The Beauty Boutique, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:35.302403	2025-10-31 18:28:35.302403
28	28	The Home Haven	Welcome to The Home Haven, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:35.398425	2025-10-31 18:28:35.398425
29	29	The Toy Trove	Welcome to The Toy Trove, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:35.494635	2025-10-31 18:28:35.494635
30	30	The Auto Annex	Welcome to The Auto Annex, your one-stop shop for all your needs.	\N	0	2025-10-31 18:28:35.590561	2025-10-31 18:28:35.590561
\.


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: nimons_user
--

COPY public.users (user_id, email, password, role, name, address, balance, created_at, updated_at) FROM stdin;
1	seller0@example.com	$2y$10$8Pb0bP0YA1suMq7c6kZHxeOhhX8CWDloobJiHvJm.PlgeDfGyfkkW	SELLER	Seller 0	Address 0	0	2025-10-31 18:28:31.79094	2025-10-31 18:28:31.79094
2	seller1@example.com	$2y$10$5Cxe/HhMqNvD4JKMkWzxtO1mRUTupqumxHPpQjOfJ/ye/RZLtSmUi	SELLER	Seller 1	Address 1	0	2025-10-31 18:28:31.891563	2025-10-31 18:28:31.891563
3	seller2@example.com	$2y$10$fOSdgWOt9BHB6uBnYCsxNeYKm33u6sJJwpDeFRcZb2ST0WW.UK11i	SELLER	Seller 2	Address 2	0	2025-10-31 18:28:31.989229	2025-10-31 18:28:31.989229
4	seller3@example.com	$2y$10$8cEWKaP9FKZR/A2KXCW0b.tO5AaFGibiS9qQN1LTp1ANy4M.XvINm	SELLER	Seller 3	Address 3	0	2025-10-31 18:28:32.087576	2025-10-31 18:28:32.087576
5	seller4@example.com	$2y$10$vkTHPCfIgrrguUPU/yqjV.L8dvx.qjxh591hFD/nIl56pkwSak.bG	SELLER	Seller 4	Address 4	0	2025-10-31 18:28:32.184963	2025-10-31 18:28:32.184963
6	seller5@example.com	$2y$10$2jdyLh9QDD7I.3Qcd/93KutOwtyqK85DtnbNzAH28UZ3Uihq.z3AO	SELLER	Seller 5	Address 5	0	2025-10-31 18:28:32.28179	2025-10-31 18:28:32.28179
7	seller6@example.com	$2y$10$5NL0pfBl97yQhAjxjUMIEOAm4QFR/1izMrWR0.cK0NApFS8opk6eS	SELLER	Seller 6	Address 6	0	2025-10-31 18:28:32.37842	2025-10-31 18:28:32.37842
8	seller7@example.com	$2y$10$oOKaHn95Rfvfwt.PyHq.FO5njbLVHliRLFcSioSQ26foc0ikerMNe	SELLER	Seller 7	Address 7	0	2025-10-31 18:28:32.47464	2025-10-31 18:28:32.47464
9	seller8@example.com	$2y$10$U7H2N0jkzdTkrdT8hgguNOMc4Svry4rr9DgxdgHzU8234Y02fi3GO	SELLER	Seller 8	Address 8	0	2025-10-31 18:28:32.570774	2025-10-31 18:28:32.570774
10	seller9@example.com	$2y$10$P0GBxtvFTd2/mBQWBFr76OQ1pRlcvUBjyFT21QHo8EGkF/4kUy3Hu	SELLER	Seller 9	Address 9	0	2025-10-31 18:28:32.66723	2025-10-31 18:28:32.66723
11	seller10@example.com	$2y$10$rzaewXoggIQqpLOVYv.utOCbdCPu6APn2NPjuskPAO7VdXVuouz9e	SELLER	Seller 10	Address 10	0	2025-10-31 18:28:32.764193	2025-10-31 18:28:32.764193
12	seller11@example.com	$2y$10$zOCx6U8y6lTLWuSrbFVSLO5hbLobUGRqdP9G3FeeNXT4RZrChPpsm	SELLER	Seller 11	Address 11	0	2025-10-31 18:28:32.861931	2025-10-31 18:28:32.861931
13	seller12@example.com	$2y$10$TqLCBw6cj1DFB24C78biGes50NNKVdAivfa/wkVdn2qRX6MRi3dkG	SELLER	Seller 12	Address 12	0	2025-10-31 18:28:32.959123	2025-10-31 18:28:32.959123
14	seller13@example.com	$2y$10$ruZILYiqK8DTlafN6WcE4.ySuF0YfgY18Sm5I1TPTp4XB92O4pTyG	SELLER	Seller 13	Address 13	0	2025-10-31 18:28:33.058774	2025-10-31 18:28:33.058774
15	seller14@example.com	$2y$10$x9Xmkwq.gwfrtjHDb709HeASj.46ayG6V2BsT4cmGcCwN6tU8PnRW	SELLER	Seller 14	Address 14	0	2025-10-31 18:28:33.157461	2025-10-31 18:28:33.157461
16	seller15@example.com	$2y$10$wGrafPN/ZI86mGlou046DeDMvc4MAoL5.ohgWl62DHSdxW2zptTbS	SELLER	Seller 15	Address 15	0	2025-10-31 18:28:33.253218	2025-10-31 18:28:33.253218
17	seller16@example.com	$2y$10$Kh7dUUpqR7WHDdfk8b7zIuEkAni3/qmWfs6mECfLW4Zu8C4tFr5Xm	SELLER	Seller 16	Address 16	0	2025-10-31 18:28:33.350286	2025-10-31 18:28:33.350286
18	seller17@example.com	$2y$10$sCzircxEG.LH1m/2t5kwhOtR7fLq8PnjaBOdu9kHgSw0bpmf9ep2i	SELLER	Seller 17	Address 17	0	2025-10-31 18:28:33.44787	2025-10-31 18:28:33.44787
19	seller18@example.com	$2y$10$8v3JEatroi5vMbfmSSgH6e1JFeaU7Bwu2xCxmNPQpkh7mEAUedum.	SELLER	Seller 18	Address 18	0	2025-10-31 18:28:33.543559	2025-10-31 18:28:33.543559
20	seller19@example.com	$2y$10$YrQjKMp/FWZYr3UaYxeqF.0C6ruTBLwGkfT/Tott2DqfWxmns0pMK	SELLER	Seller 19	Address 19	0	2025-10-31 18:28:33.639931	2025-10-31 18:28:33.639931
21	seller20@example.com	$2y$10$on.oHXqXUti6pOPQ44eeQOdcbsMW3/wrrX3N41gmf2uANu8vwWQ0q	SELLER	Seller 20	Address 20	0	2025-10-31 18:28:33.736002	2025-10-31 18:28:33.736002
22	seller21@example.com	$2y$10$bpsB9mbdxrj1/L1pN4Ex5O7IazLLTOyEdAF4ykx3/qWoLx/4xGNBi	SELLER	Seller 21	Address 21	0	2025-10-31 18:28:33.83268	2025-10-31 18:28:33.83268
23	seller22@example.com	$2y$10$PdPmUU6hKUWUEb5VjKZ1MuVzvYnL/x5rb3rTuyrz6TUyx4AApxcHa	SELLER	Seller 22	Address 22	0	2025-10-31 18:28:34.915327	2025-10-31 18:28:34.915327
24	seller23@example.com	$2y$10$OT3W.AllQ0nplSjm/8uKZeLX/SfULmzr4XbShtCR0LRo6lfqnL1B.	SELLER	Seller 23	Address 23	0	2025-10-31 18:28:35.011211	2025-10-31 18:28:35.011211
25	seller24@example.com	$2y$10$k9uW9/IRRKrdZ3dpZ3AJseTwWXJURKYyAPfOnKNWuvEJG7oEydkPS	SELLER	Seller 24	Address 24	0	2025-10-31 18:28:35.107204	2025-10-31 18:28:35.107204
26	seller25@example.com	$2y$10$mUelvJhAViqXTLKqCKuI1eOsIDh/6AaA/PIY3rOiet3S/ElbWGwgi	SELLER	Seller 25	Address 25	0	2025-10-31 18:28:35.20345	2025-10-31 18:28:35.20345
27	seller26@example.com	$2y$10$qZ1L/g4v7e/Mp79MjLDnkOWlpKbyP//U0p7Ll/IoiK2x896z.dPIu	SELLER	Seller 26	Address 26	0	2025-10-31 18:28:35.299922	2025-10-31 18:28:35.299922
28	seller27@example.com	$2y$10$G1Tz1uQmeQd//LeIXhmsFOtDyV/3CcuU/lgjR6bYmqQR2ONbE.CcW	SELLER	Seller 27	Address 27	0	2025-10-31 18:28:35.395783	2025-10-31 18:28:35.395783
29	seller28@example.com	$2y$10$BBwy4/Cm1QDi99LjC6TEwOGSp5V3VIeXohxYsoXe6yWdOuFW0Jovu	SELLER	Seller 28	Address 28	0	2025-10-31 18:28:35.492107	2025-10-31 18:28:35.492107
30	seller29@example.com	$2y$10$rCL2d6Dwd24EbLJaBE9V4.uiXQfG9DZJ.mugu6j4k1PvLTwBRXuVe	SELLER	Seller 29	Address 29	0	2025-10-31 18:28:35.588423	2025-10-31 18:28:35.588423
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

\unrestrict jYW5oQtpssxBRSebsq8BylZNaVnheMS9ef85gocOLSGtGMaz7rT9WvPfYhm7rVU

